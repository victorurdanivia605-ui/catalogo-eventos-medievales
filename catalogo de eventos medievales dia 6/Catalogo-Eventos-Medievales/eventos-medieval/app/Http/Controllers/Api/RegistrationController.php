<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RegistrationController extends Controller
{
    public function store(Request $request, Event $event): JsonResponse
    {
        $data = $request->validate([
            'attendee_name' => ['required', 'string', 'min:2', 'max:120'],
            'attendee_email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
        ]);

        $data['attendee_email'] = mb_strtolower(trim($data['attendee_email']));

        $result = DB::transaction(function () use ($request, $event, $data): array {
            // Serializa altas simultáneas para respetar la capacidad disponible.
            $lockedEvent = Event::query()->lockForUpdate()->findOrFail($event->id);
            $existing = $lockedEvent->registrations()
                ->whereRaw('LOWER(attendee_email) = ?', [$data['attendee_email']])
                ->first();

            if ($existing && $existing->status !== 'cancelled') {
                throw ValidationException::withMessages([
                    'attendee_email' => 'Este correo ya tiene una inscripción activa para el evento.',
                ]);
            }

            $activeCount = $lockedEvent->registrations()->where('status', '!=', 'cancelled')->count();
            if ($lockedEvent->capacity !== null && $activeCount >= $lockedEvent->capacity) {
                throw ValidationException::withMessages([
                    'capacity' => 'Este evento ya alcanzó su capacidad.',
                ]);
            }

            if ($existing) {
                $existing->update([
                    ...$data,
                    'user_id' => $request->user()?->id,
                    'status' => 'confirmed',
                ]);
                return ['registration' => $existing->fresh(), 'created' => false];
            }

            $registration = Registration::create([
                ...$data,
                'event_id' => $lockedEvent->id,
                'user_id' => $request->user()?->id,
                'status' => 'confirmed',
            ]);

            return ['registration' => $registration, 'created' => true];
        });

        return response()->json([
            'message' => $result['created'] ? 'Inscripción confirmada.' : 'Inscripción reactivada correctamente.',
            'data' => $result['registration'],
        ], $result['created'] ? 201 : 200);
    }

    public function index(Request $request, Event $event): JsonResponse
    {
        if ($request->user()->role !== 'admin' && $event->user_id !== $request->user()->id) {
            return response()->json(['message' => 'No tienes acceso a estas inscripciones.'], 403);
        }

        return response()->json(['data' => $event->registrations()->latest()->get()]);
    }

    public function mine(Request $request): JsonResponse
    {
        return response()->json([
            'data' => Registration::with('event:id,title,event_date,location')
                ->where('user_id', $request->user()->id)
                ->latest()
                ->get(),
        ]);
    }

    public function updateStatus(Request $request, Registration $registration): JsonResponse
    {
        $data = $request->validate(['status' => ['required', 'in:confirmed,cancelled,attended']]);

        $updated = DB::transaction(function () use ($request, $registration, $data): Registration {
            $event = Event::query()->lockForUpdate()->findOrFail($registration->event_id);
            $lockedRegistration = Registration::query()->lockForUpdate()->findOrFail($registration->id);

            if ($request->user()->role !== 'admin' && $event->user_id !== $request->user()->id) {
                abort(403, 'No tienes permisos para modificar esta inscripción.');
            }

            if ($data['status'] !== 'cancelled' && $lockedRegistration->status === 'cancelled') {
                $activeCount = $event->registrations()->where('status', '!=', 'cancelled')->count();
                if ($event->capacity !== null && $activeCount >= $event->capacity) {
                    throw ValidationException::withMessages([
                        'status' => 'No se puede reactivar la inscripción: el evento ya alcanzó su capacidad.',
                    ]);
                }
            }

            $lockedRegistration->update($data);
            return $lockedRegistration->fresh();
        });

        return response()->json(['data' => $updated], 200);
    }

}
