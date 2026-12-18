<?php
namespace Database\Seeders;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  $admin=User::firstOrCreate(['correo'=>'admin@cronicas.test'],['nombre'=>'Administrador del Reino','contrasena'=>'Reino2026!','rol'=>'admin']);
  Event::firstOrCreate(['titulo'=>'Jornada Medieval: mercado, música y oficios'],['usuario_id'=>$admin->id,'descripcion'=>'Jornada cultural con mercado artesanal, música de inspiración histórica, relatos y demostraciones de oficios tradicionales.','fecha_evento'=>'2027-01-16','hora_inicio'=>'10:00','hora_fin'=>'18:00','lugar'=>'Plaza del Encuentro (lugar ficticio para este proyecto académico)','tematica'=>'Mercado medieval, música, relatos y oficios tradicionales','vestimenta_sugerida'=>'Opcional: ropa inspirada en la época medieval','capacidad'=>150]);
 }
}
