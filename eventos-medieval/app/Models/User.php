<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class User extends Authenticatable {
 public const CREATED_AT = 'creado_en';
 public const UPDATED_AT = 'actualizado_en';
 use HasFactory;
 protected $table = 'usuarios';
 protected $fillable = ['nombre','correo','contrasena','rol'];
 protected $hidden = ['contrasena','token_recordar'];
 protected $rememberTokenName = 'token_recordar';
 protected function casts(): array { return ['contrasena' => 'hashed']; }
 public function getAuthPasswordName(): string { return 'contrasena'; }
 public function getAuthPassword(): string { return $this->contrasena; }
 public function getRememberTokenName(): string { return 'token_recordar'; }
 public function getRoleAttribute() { return $this->rol; }
 public function getNameAttribute() { return $this->nombre; }
 public function getEmailAttribute() { return $this->correo; }
 public function events() { return $this->hasMany(Event::class, 'usuario_id'); }
 public function registrations() { return $this->hasMany(Registration::class, 'usuario_id'); }
 public function toArray(): array { $data = parent::toArray(); foreach (['nombre'=>'name','correo'=>'email','rol'=>'role'] as $from=>$to) { if (array_key_exists($from,$data)) { $data[$to]=$data[$from]; unset($data[$from]); } } return $data; }
}
