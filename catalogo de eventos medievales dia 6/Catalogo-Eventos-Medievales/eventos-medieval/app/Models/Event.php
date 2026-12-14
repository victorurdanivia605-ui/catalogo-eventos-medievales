<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Event extends Model {
 use HasFactory;
 protected $fillable=['user_id','title','description','event_date','start_time','end_time','location','theme','clothing_suggestion','capacity'];
 protected function casts(): array { return ['event_date'=>'date:Y-m-d','capacity'=>'integer']; }
 public function organizer(){ return $this->belongsTo(User::class,'user_id'); }
 public function registrations(){ return $this->hasMany(Registration::class); }
}