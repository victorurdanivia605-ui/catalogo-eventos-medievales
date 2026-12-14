<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Event::query()
            ->with('organizer:id,name')
            ->withCount(['registrations as registrations_count' => fn ($registrations) => $registrations->where('status', '!=', 'cancelled')])
            ->orderBy('event_date');

        if ($request->boolean('mine') && $request->user()) {
            $query->where('user_id', $request->user()->id);
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $query->where(fn ($builder) => $builder
                ->where('title', 'like', "%{$term}%")
                ->orWhere('theme', 'like', "%{$term}%")
                ->orWhere('location', 'like', "%{$term}%"));
        }

        if ($request->filled('theme')) {
            $query->where('theme', 'like', '%' . trim((string) $request->query('theme')) . '%');
        }

        return response()->json(['data' => $query->get()]);
    }

    public function store(StoreEventRequest $request): JsonResponse
    {
        $event = Event::create([...$request->validated(), 'user_id' => $request->user()->id]);

        return response()->json([
            'message' => 'Evento publicado en la crónica.',
            'data' => $event->load('organizer:id,name')->loadCount(['registrations as registrations_count' => fn ($registrations) => $registrations->where('status', '!=', 'cancelled')]),
        ], 201);
    }

    public function show(Event $event): JsonResponse
    {
        return response()->json([
            'data' => $event->load('organizer:id,name')->loadCount(['registrations as registrations_count' => fn ($registrations) => $registrations->where('status', '!=', 'cancelled')]),
        ]);
    }

    public function update(UpdateEventRequest $request, Event $event): JsonResponse
    {
        if ($request->user()->role !== 'admin' && $event->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Solo puedes modificar tus propios eventos.'], 403);
        }

        $validated = $request->validated();
        if (array_key_exists('capacity', $validated) && $validated['capacity'] !== null) {
            $activeRegistrations = $event->registrations()->where('status', '!=', 'cancelled')->count();
            if ($validated['capacity'] < $activeRegistrations) {
                return response()->json([
                    'message' => 'La capacidad no puede ser menor que las inscripciones activas.',
                    'errors' => ['capacity' => ['La capacidad no puede ser menor que las inscripciones activas.']],
                ], 422);
            }
        }
        $event->update($validated);

        return response()->json([
            'message' => 'Evento actualizado correctamente.',
            'data' => $event->fresh()->load('organizer:id,name')->loadCount(['registrations as registrations_count' => fn ($registrations) => $registrations->where('status', '!=', 'cancelled')]),
        ], 200);
    }

    public function destroy(Request $request, Event $event): JsonResponse
    {
        if ($request->user()->role !== 'admin' && $event->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Solo puedes eliminar tus propios eventos.'], 403);
        }

        $event->delete();

        return response()->json(['message' => 'Evento eliminado correctamente.']);
    }
}
