<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
class EventController extends Controller {
 private function query() { return Event::query()->with('organizer:id,nombre')->withCount(['registrations as registrations_count' => fn ($q) => $q->where('estado','!=','cancelled')]); }
 public function index(Request $request): JsonResponse {
  $query=$this->query()->orderBy('fecha_evento');
  if($request->boolean('mine') && $request->user()) $query->where('usuario_id',$request->user()->id);
  if($request->filled('q')) { $term=trim((string)$request->query('q')); $query->where(fn($b)=>$b->where('titulo','like',"%{$term}%")->orWhere('tematica','like',"%{$term}%")->orWhere('lugar','like',"%{$term}%")); }
  if($request->filled('theme')) $query->where('tematica','like','%'.trim((string)$request->query('theme')).'%');
  return response()->json(['data'=>$query->get()]);
 }
 public function store(StoreEventRequest $request): JsonResponse {
  $event=Event::create([...Event::fromApi($request->validated()),'usuario_id'=>$request->user()->id]);
  return response()->json(['message'=>'Evento publicado en la crónica.','data'=>$this->query()->findOrFail($event->id)],201);
 }
 public function show(Event $event): JsonResponse { return response()->json(['data'=>$this->query()->findOrFail($event->id)]); }
 public function update(UpdateEventRequest $request, Event $event): JsonResponse {
  if($request->user()->rol!=='admin' && $event->usuario_id!==$request->user()->id) return response()->json(['message'=>'Solo puedes modificar tus propios eventos.'],403);
  $validated=$request->validated();
  if(array_key_exists('capacity',$validated) && $validated['capacity']!==null) { $active=$event->registrations()->where('estado','!=','cancelled')->count(); if($validated['capacity']<$active) return response()->json(['message'=>'La capacidad no puede ser menor que las inscripciones activas.','errors'=>['capacity'=>['La capacidad no puede ser menor que las inscripciones activas.']]],422); }
  $event->update(Event::fromApi($validated));
  return response()->json(['message'=>'Evento actualizado correctamente.','data'=>$this->query()->findOrFail($event->id)]);
 }
 public function destroy(Request $request, Event $event): JsonResponse {
  if($request->user()->rol!=='admin' && $event->usuario_id!==$request->user()->id) return response()->json(['message'=>'Solo puedes eliminar tus propios eventos.'],403);
  $event->delete(); return response()->json(['message'=>'Evento eliminado correctamente.']);
 }
}
