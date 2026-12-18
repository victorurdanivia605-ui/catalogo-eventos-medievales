<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Event extends Model {
 public const CREATED_AT = 'creado_en';
 public const UPDATED_AT = 'actualizado_en';
 use HasFactory;
 protected $table = 'eventos';
 protected $fillable = ['usuario_id','titulo','descripcion','fecha_evento','hora_inicio','hora_fin','lugar','tematica','vestimenta_sugerida','capacidad'];
 protected function casts(): array { return ['fecha_evento'=>'date:Y-m-d','capacidad'=>'integer']; }
 public function getStartTimeAttribute() { return $this->hora_inicio; }
 public function getEndTimeAttribute() { return $this->hora_fin; }
 public function getCapacityAttribute() { return $this->capacidad; }
 public function getEventDateAttribute() { return $this->fecha_evento; }
 public function organizer() { return $this->belongsTo(User::class,'usuario_id'); }
 public function registrations() { return $this->hasMany(Registration::class,'evento_id'); }
 public static function fromApi(array $data): array { $map=['user_id'=>'usuario_id','title'=>'titulo','description'=>'descripcion','event_date'=>'fecha_evento','start_time'=>'hora_inicio','end_time'=>'hora_fin','location'=>'lugar','theme'=>'tematica','clothing_suggestion'=>'vestimenta_sugerida','capacity'=>'capacidad']; $out=[]; foreach($map as $api=>$db) if(array_key_exists($api,$data)) $out[$db]=$data[$api]; return $out; }
 public function toArray(): array { $data=parent::toArray(); $map=['usuario_id'=>'user_id','titulo'=>'title','descripcion'=>'description','fecha_evento'=>'event_date','hora_inicio'=>'start_time','hora_fin'=>'end_time','lugar'=>'location','tematica'=>'theme','vestimenta_sugerida'=>'clothing_suggestion','capacidad'=>'capacity']; foreach($map as $db=>$api) if(array_key_exists($db,$data)){ $data[$api]=$data[$db]; unset($data[$db]); } return $data; }
}
