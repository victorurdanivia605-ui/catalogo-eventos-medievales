<?php
namespace Database\Seeders;
use App\Models\Event; use App\Models\User; use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder { public function run():void {
 $admin=User::firstOrCreate(['email'=>'admin@cronicas.test'],['name'=>'Administrador del Reino','password'=>'Reino2026!','role'=>'admin']);
 Event::firstOrCreate(['title'=>'Jornada Medieval: mercado, música y oficios'],['user_id'=>$admin->id,'description'=>'Jornada cultural con mercado artesanal, música de inspiración histórica, relatos y demostraciones de oficios tradicionales.','event_date'=>'2027-01-16','start_time'=>'10:00','end_time'=>'18:00','location'=>'Plaza del Encuentro (lugar ficticio para este proyecto académico)','theme'=>'Mercado medieval, música, relatos y oficios tradicionales','clothing_suggestion'=>'Opcional: ropa inspirada en la época medieval','capacity'=>150]);
} }