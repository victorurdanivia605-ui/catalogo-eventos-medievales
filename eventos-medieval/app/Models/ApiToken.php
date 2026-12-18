<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ApiToken extends Model {
 public const CREATED_AT = 'creado_en';
 public const UPDATED_AT = 'actualizado_en';
 protected $table = 'tokens_api';
 protected $fillable = ['usuario_id','hash_token','nombre','ultimo_uso'];
 protected $hidden = ['hash_token'];
 public function user() { return $this->belongsTo(User::class,'usuario_id'); }
}
