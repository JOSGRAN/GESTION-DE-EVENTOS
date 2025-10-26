<?php

namespace App\Http\Controllers;

use App\Models\InvitationLog;
use App\Models\Event;
use App\Models\Guest;
use App\Jobs\SendInvitationJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class InvitationLogController extends Controller
{
    public function index(Request $request)
    {
        $query = InvitationLog::with(['guest','event'])->latest();

        if ($request->filled('provider')) {
            $query->where('provider', $request->provider);
        }
        if ($request->filled('channel')) {
            $query->where('channel', $request->channel);
        }
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $logs = $query->paginate(20)->appends($request->query());

        $queued = Guest::where('estado_invitacion','En cola')->count();
        $pending = Guest::where(function($q){
            $q->whereNull('estado_invitacion')->orWhere('estado_invitacion','Pendiente');
        })->count();

        $queuedForEvent = null; $pendingForEvent = null; $selectedEvent = null;
        if ($request->filled('event_id')) {
            $selectedEvent = Event::find($request->event_id);
            if ($selectedEvent) {
                $queuedForEvent = Guest::where('estado_invitacion','En cola')->where('event_id',$selectedEvent->id)->count();
                $pendingForEvent = Guest::where(function($q){
                    $q->whereNull('estado_invitacion')->orWhere('estado_invitacion','Pendiente');
                })->where('event_id',$selectedEvent->id)->count();
            }
        }

        // Jobs table counts (only for database driver)
        $jobsPending = null; $jobsInProgress = null;
        $defaultDriver = config('queue.default');
        if ($defaultDriver === 'database') {
            $queueName = config('queue.connections.database.queue', 'default');
            $jobsPending = DB::table('jobs')->where('queue', $queueName)->whereNull('reserved_at')->count();
            $jobsInProgress = DB::table('jobs')->where('queue', $queueName)->whereNotNull('reserved_at')->count();
        }

        // Simple stats + extras
        $stats = [
            'total' => InvitationLog::count(),
            'sent' => InvitationLog::where('status','sent')->count(),
            'failed' => InvitationLog::where('status','failed')->count(),
            'queued' => $queued,
            'pending' => $pending,
            'queuedForEvent' => $queuedForEvent,
            'pendingForEvent' => $pendingForEvent,
            'byProvider' => InvitationLog::selectRaw('provider, COUNT(*) as c')->groupBy('provider')->pluck('c','provider'),
            'byChannel' => InvitationLog::selectRaw('channel, COUNT(*) as c')->groupBy('channel')->pluck('c','channel'),
            'jobsPending' => $jobsPending,
            'jobsInProgress' => $jobsInProgress,
        ];

        $recentFailures = InvitationLog::with(['guest','event'])
            ->where('status','failed')
            ->latest()
            ->limit(5)
            ->get();

        // Worker health indicator
        $lastProcessedAt = Cache::get('worker:last_job_processed_at');
        $hasQueued = $queued > 0;
        $isActive = false;
        if ($lastProcessedAt) {
            $isActive = Carbon::parse($lastProcessedAt)->gt(now()->subMinutes(5));
        }
        $workerHealth = [
            'active' => $isActive,
            'last_processed_at' => $lastProcessedAt,
            'has_queued' => $hasQueued,
        ];

        $events = Event::orderBy('fecha','desc')->get();

        return view('invitations.index', compact('logs','stats','events','recentFailures','workerHealth','selectedEvent'));
    }

    public function retry(InvitationLog $log)
    {
        if (!$log->guest_id) {
            return back()->with('error','No se puede reintentar: invitado desconocido');
        }
        $guest = Guest::find($log->guest_id);
        if (!$guest) {
            return back()->with('error','El invitado ya no existe');
        }
        dispatch(new SendInvitationJob($guest->id));
        $guest->estado_invitacion = 'En cola';
        $guest->invitation_sent_at = null;
        $guest->save();

        // Log audit entry for retry request
        InvitationLog::create([
            'guest_id' => $guest->id,
            'event_id' => $guest->event_id,
            'channel' => $log->channel ?? 'simulated',
            'provider' => $log->provider ?? 'simulated',
            'status' => 'retry_requested',
            'status_code' => null,
            'external_id' => null,
            'error_message' => 'Manual retry requested',
            'sent_at' => null,
        ]);

        return back()->with('status','Invitación reencolada para '.$guest->nombre);
    }
}