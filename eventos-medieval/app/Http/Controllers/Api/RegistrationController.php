<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class RegistrationController extends Controller {
 public function store(Request $request, Event $event): JsonResponse {
  $input=$request->validate(['attendee_name'=>['required','string','min:2','max:120'],'attendee_email'=>['required','email','max:180'],'phone'=>['nullable','string','max:40']]);
  $data=['nombre_asistente'=>$input['attendee_name'],'correo_asistente'=>mb_strtolower(trim($input['attendee_email'])),'telefono'=>$input['phone']??null];
  $result=DB::transaction(function() use($request,$event,$data): array {
   $locked=Event::query()->lockForUpdate()->findOrFail($event->id);
   $existing=$locked->registrations()->whereRaw('LOWER(correo_asistente) = ?',[$data['correo_asistente']])->first();
   if($existing && $existing->estado!=='cancelled') throw ValidationException::withMessages(['attendee_email'=>'Este correo ya tiene una inscripción activa para el evento.']);
   $active=$locked->registrations()->where('estado','!=','cancelled')->count();
   if($locked->capacidad!==null && $active >= $locked->capacidad) throw ValidationException::withMessages(['capacity'=>'Este evento ya alcanzó su capacidad.']);
   if($existing) { $existing->update([...$data,'usuario_id'=>$request->user()?->id,'estado'=>'confirmed']); return ['registration'=>$existing->fresh(),'created'=>false]; }
   $registration=Registration::create([...$data,'evento_id'=>$locked->id,'usuario_id'=>$request->user()?->id,'estado'=>'confirmed']);
   return ['registration'=>$registration,'created'=>true];
  });
  return response()->json(['message'=>$result['created']?'Inscripción confirmada.':'Inscripción reactivada correctamente.','data'=>$result['registration']],$result['created']?201:200);
 }
 public function index(Request $request, Event $event): JsonResponse {
  if($request->user()->rol!=='admin' && $event->usuario_id!==$request->user()->id) return response()->json(['message'=>'No tienes acceso a estas inscripciones.'],403);
  return response()->json(['data'=>$event->registrations()->latest()->get()]);
 }
 public function mine(Request $request): JsonResponse {
  return response()->json(['data'=>Registration::with('event:id,titulo,fecha_evento,lugar')->where('usuario_id',$request->user()->id)->latest()->get()]);
 }
 public function updateStatus(Request $request, Registration $registration): JsonResponse {
  $input=$request->validate(['status'=>['required','in:confirmed,cancelled,attended']]);
  $updated=DB::transaction(function() use($request,$registration,$input): Registration {
   $event=Event::query()->lockForUpdate()->findOrFail($registration->evento_id);
   $locked=Registration::query()->lockForUpdate()->findOrFail($registration->id);
   if($request->user()->rol!=='admin' && $event->usuario_id!==$request->user()->id) abort(403,'No tienes permisos para modificar esta inscripción.');
   if($input['status']!=='cancelled' && $locked->estado==='cancelled') { $active=$event->registrations()->where('estado','!=','cancelled')->count(); if($event->capacidad!==null && $active >= $event->capacidad) throw ValidationException::withMessages(['status'=>'No se puede reactivar la inscripción: el evento ya alcanzó su capacidad.']); }
   $locked->update(['estado'=>$input['status']]); return $locked->fresh();
  });
  return response()->json(['data'=>$updated]);
 }
}
