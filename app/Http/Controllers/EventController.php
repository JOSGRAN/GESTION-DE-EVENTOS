<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::orderBy('fecha', 'desc')->paginate(15);
        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre_evento' => ['required','string','max:255'],
            'fecha' => ['required','date'],
            'ubicacion' => ['nullable','string','max:255'],
            'mensaje_base' => ['nullable','string'],
            'imagen_path' => ['nullable','string','max:255'],
        ]);
        Event::create($data);
        return redirect()->route('events.index')->with('status','Evento creado');
    }

    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $data = $request->validate([
            'nombre_evento' => ['required','string','max:255'],
            'fecha' => ['required','date'],
            'ubicacion' => ['nullable','string','max:255'],
            'mensaje_base' => ['nullable','string'],
            'imagen_path' => ['nullable','string','max:255'],
        ]);
        $event->update($data);
        return redirect()->route('events.index')->with('status','Evento actualizado');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('events.index')->with('status','Evento eliminado');
    }
}
