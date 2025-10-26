<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Services\Invitation\InvitationService;
use App\Jobs\SendInvitationJob;
use Illuminate\Support\Facades\Storage;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $query = Guest::with('event')->latest();
        if ($request->filled('lado_pareja')) {
            $query->where('lado_pareja', $request->input('lado_pareja'));
        }
        if ($request->filled('tipo_invitado')) {
            $query->where('tipo_invitado', $request->input('tipo_invitado'));
        }
        $guests = $query->paginate(15)->withQueryString();

        $counts = [
            'novio_familiares' => Guest::where('lado_pareja','Novio')->where('tipo_invitado','Familiar')->count(),
            'novia_familiares' => Guest::where('lado_pareja','Novia')->where('tipo_invitado','Familiar')->count(),
        ];

        return view('guests.index', compact('guests','counts'));
    }

    public function create()
    {
        $events = Event::orderBy('fecha', 'desc')->get();
        return view('guests.create', compact('events'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required','string','max:255'],
            'telefono' => ['required','string','max:20'],
            'email' => ['nullable','email'],
            'event_id' => ['required','exists:events,id'],
            'tipo_invitado' => ['required','in:Familiar,Amigo,Otro'],
            'lado_pareja' => ['required','in:Novio,Novia'],
            'parentesco' => ['nullable','string','max:50'],
            'mensaje_personalizado' => ['nullable','string'],
            'invitation_image' => ['nullable','image','mimes:jpeg,jpg,png','max:2048'],
        ]);

        // Normalizar el teléfono: quitar espacios y prefijar +51 si falta
        $telefono = preg_replace('/\s+/', '', $data['telefono']);
        if (!str_starts_with($telefono, '+51')) {
            // si viene como nueve dígitos, agregamos +51
            if (preg_match('/^\d{9}$/', $telefono)) {
                $telefono = '+51'.$telefono;
            }
        }
        if (!preg_match('/^\+51\d{9}$/', $telefono)) {
            return back()->withErrors(['telefono' => 'El teléfono debe tener formato +51xxxxxxxxx (9 dígitos).'])->withInput();
        }
        $data['telefono'] = $telefono;

        // Guardar imagen si fue subida
        if ($request->hasFile('invitation_image')) {
            $path = $request->file('invitation_image')->store('invitations', 'public');
            $data['invitation_image_path'] = $path;
        }

        Guest::create($data);
        return redirect()->route('guests.index')->with('status','Invitado creado');
    }

    public function edit(Guest $guest)
    {
        $events = Event::orderBy('fecha', 'desc')->get();
        return view('guests.edit', compact('guest','events'));
    }

    public function update(Request $request, Guest $guest)
    {
        $data = $request->validate([
            'nombre' => ['required','string','max:255'],
            'telefono' => ['required','string','max:20'],
            'email' => ['nullable','email'],
            'event_id' => ['required','exists:events,id'],
            'estado_invitacion' => ['nullable','string'],
            'tipo_invitado' => ['required','in:Familiar,Amigo,Otro'],
            'lado_pareja' => ['required','in:Novio,Novia'],
            'parentesco' => ['nullable','string','max:50'],
            'mensaje_personalizado' => ['nullable','string'],
            'invitation_image' => ['nullable','image','mimes:jpeg,jpg,png','max:2048'],
        ]);

        $telefono = preg_replace('/\s+/', '', $data['telefono']);
        if (!str_starts_with($telefono, '+51')) {
            if (preg_match('/^\d{9}$/', $telefono)) {
                $telefono = '+51'.$telefono;
            }
        }
        if (!preg_match('/^\+51\d{9}$/', $telefono)) {
            return back()->withErrors(['telefono' => 'El teléfono debe tener formato +51xxxxxxxxx (9 dígitos).'])->withInput();
        }
        $data['telefono'] = $telefono;

        if ($request->hasFile('invitation_image')) {
            $path = $request->file('invitation_image')->store('invitations', 'public');
            $data['invitation_image_path'] = $path;
        }

        $guest->update($data);
        return redirect()->route('guests.index')->with('status','Invitado actualizado');
    }

    public function destroy(Guest $guest)
    {
        $guest->delete();
        return redirect()->route('guests.index')->with('status','Invitado eliminado');
    }

    public function sendInvitation(Guest $guest)
    {
        if (config('services.invitations.async')) {
            dispatch(new SendInvitationJob($guest->id));
            $guest->estado_invitacion = 'En cola';
            $guest->invitation_sent_at = null;
            $guest->save();
            return back()->with('status','Invitación encolada para '.$guest->nombre);
        }

        $service = app(InvitationService::class);
        $result = $service->sendToGuest($guest);

        if ($result->success) {
            $guest->estado_invitacion = 'Enviada';
            $guest->invitation_sent_at = now();
            $guest->save();
            return back()->with('status','Invitación enviada a '.$guest->nombre);
        }

        return back()->with('error', 'No se pudo enviar la invitación: '.($result->error ?? 'Error desconocido'));
    }

    public function sendAll(Request $request)
    {
        $request->validate(['event_id' => ['required','exists:events,id']]);
        $event = Event::find($request->event_id);
        $guests = Guest::where('event_id', $event->id)->get();

        if (config('services.invitations.async')) {
            foreach ($guests as $guest) {
                dispatch(new SendInvitationJob($guest->id));
                $guest->estado_invitacion = 'En cola';
                $guest->invitation_sent_at = null;
                $guest->save();
            }
            return back()->with('status', "Invitaciones encoladas para '{$event->nombre_evento}': {$guests->count()} en cola");
        }

        $service = app(InvitationService::class);

        $sent = 0; $failed = 0;
        foreach ($guests as $guest) {
            $result = $service->sendToGuest($guest);
            if ($result->success) {
                $guest->estado_invitacion = 'Enviada';
                $guest->invitation_sent_at = now();
                $guest->save();
                $sent++;
            } else {
                $failed++;
            }
        }

        return back()->with('status', "Invitaciones enviadas para '{$event->nombre_evento}': {$sent} exitosas, {$failed} fallidas");
    }
}
