<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Registration extends Model {
 public const CREATED_AT = 'creado_en';
 public const UPDATED_AT = 'actualizado_en';
 protected $table = 'inscripciones';
 protected $fillable = ['evento_id','usuario_id','nombre_asistente','correo_asistente','telefono','estado'];
 public function event() { return $this->belongsTo(Event::class,'evento_id'); }
 public function user() { return $this->belongsTo(User::class,'usuario_id'); }
 public function toArray(): array { $data=parent::toArray(); $map=['evento_id'=>'event_id','usuario_id'=>'user_id','nombre_asistente'=>'attendee_name','correo_asistente'=>'attendee_email','telefono'=>'phone','estado'=>'status']; foreach($map as $db=>$api) if(array_key_exists($db,$data)){ $data[$api]=$data[$db]; unset($data[$db]); } return $data; }
}
