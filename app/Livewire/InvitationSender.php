<?php

namespace App\Livewire;

use App\Models\Event;
use App\Models\Guest;
use App\Models\InvitationLog;
use App\Notifications\WhatsAppInvitation;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Services\Invitation\InvitationService;

class InvitationSender extends Component
{
    use WithFileUploads;

    public int $step = 1;
    public ?int $selectedEventId = null;
    public string $messageTemplate = '';
    public $image; // \Livewire\Features\SupportFileUploads\TemporaryUploadedFile

    public array $massLinks = [];

    public function mount(?int $eventId = null): void
    {
        $this->selectedEventId = $eventId ?? (int) Event::orderBy('fecha', 'desc')->value('id');
        $this->loadTemplate();
    }

    public function loadTemplate(): void
    {
        $event = Event::find($this->selectedEventId);
        $this->messageTemplate = $event?->mensaje_base ?? 'Hola [guest_name], te invitamos a [event_name]';
    }

    public function updatedSelectedEventId(): void
    {
        $this->loadTemplate();
    }

    public function nextStep(): void
    {
        $this->step = min($this->step + 1, 3);
    }

    public function prevStep(): void
    {
        $this->step = max($this->step - 1, 1);
    }

    public function handleMassSend(): void
    {
        $event = Event::findOrFail($this->selectedEventId);

        $imageUrl = null;
        if ($this->image) {
            $path = $this->image->store('public/invitations');
            $imageUrl = Storage::url($path);
        }

        $guests = Guest::where('event_id', $event->id)
            ->where(function ($q) {
                $q->whereNull('estado_invitacion')->orWhere('estado_invitacion', 'Pendiente');
            })->get();

        $links = [];
        foreach ($guests as $guest) {
            $notification = new WhatsAppInvitation($event, $guest, $imageUrl, $this->messageTemplate);
            $url = $notification->toWhatsApp();
            $links[] = ['guest' => $guest->nombre, 'url' => $url];

            InvitationLog::create([
                'guest_id' => $guest->id,
                'event_id' => $guest->event_id,
                'channel' => 'whatsapp',
                'provider' => 'simulated',
                'status' => 'prepared',
                'status_code' => null,
                'external_id' => $url,
                'error_message' => null,
                'sent_at' => null,
            ]);
        }

        $this->massLinks = $links;
        $this->dispatch('notify', title: 'Enlaces generados', body: 'Se prepararon las invitaciones de WhatsApp.');
    }

    public function sendAuto(): void
    {
        $event = Event::findOrFail($this->selectedEventId);

        $guests = Guest::where('event_id', $event->id)
            ->where(function ($q) {
                $q->whereNull('estado_invitacion')->orWhere('estado_invitacion', 'Pendiente');
            })->get();

        $service = app(InvitationService::class);

        $sent = 0; $failed = 0;
        foreach ($guests as $guest) {
            $result = $service->sendToGuest($guest);
            if ($result->success) {
                $guest->estado_invitacion = 'Enviada';
                $guest->invitation_sent_at = now();
                $sent++;
            } else {
                $guest->estado_invitacion = 'Fallida';
                $failed++;
            }
            try { $guest->save(); } catch (\Throwable $e) { /* swallow */ }
        }

        $driver = config('services.invitations.driver');
        $provider = config('services.invitations.whatsapp.provider');
        $this->dispatch('notify', title: 'Envío automático', body: "Driver: {$driver} · Provider: {$provider} · Exitosas: {$sent} · Fallidas: {$failed}");
    }

    public function render()
    {
        $events = Event::orderBy('fecha', 'desc')->get();
        return view('livewire.invitation-sender', compact('events'));
    }
}