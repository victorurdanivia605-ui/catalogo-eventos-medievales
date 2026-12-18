<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
class AuthController extends Controller {
 private function publicUser(User $user): array { return ['id'=>$user->id,'name'=>$user->nombre,'email'=>$user->correo,'role'=>$user->rol]; }
 private function issue(User $user): array { $plain=bin2hex(random_bytes(32)); ApiToken::create(['usuario_id'=>$user->id,'hash_token'=>hash('sha256',$plain),'nombre'=>'web']); return ['token'=>$plain,'user'=>$this->publicUser($user)]; }
 public function login(Request $request) { $data=$request->validate(['email'=>['required','email'],'password'=>['required','string']]); $user=User::where('correo',$data['email'])->first(); if(!$user || !Hash::check($data['password'],$user->contrasena)) return response()->json(['message'=>'Correo o contraseña incorrectos.'],422); return response()->json($this->issue($user)); }
 public function register(Request $request) { $data=$request->validate(['name'=>['required','string','min:2','max:120'],'email'=>['required','email','max:180','unique:usuarios,correo'],'password'=>['required',Password::min(8)->letters()->numbers()]]); $user=User::create(['nombre'=>$data['name'],'correo'=>$data['email'],'contrasena'=>$data['password'],'rol'=>'attendee']); return response()->json($this->issue($user),201); }
 public function logout(Request $request) { ApiToken::where('hash_token',hash('sha256',$request->bearerToken()))->delete(); return response()->json(['message'=>'Sesión cerrada.']); }
 public function me(Request $request) { return response()->json(['user'=>$this->publicUser($request->user())]); }
 public function createOrganizer(Request $request) { $data=$request->validate(['name'=>['required','string','min:2','max:120'],'email'=>['required','email','max:180','unique:usuarios,correo'],'password'=>['required',Password::min(8)->letters()->numbers()]]); $user=User::create(['nombre'=>$data['name'],'correo'=>$data['email'],'contrasena'=>$data['password'],'rol'=>'organizer']); return response()->json(['message'=>'Organizador creado.','user'=>$this->publicUser($user)],201); }
}
