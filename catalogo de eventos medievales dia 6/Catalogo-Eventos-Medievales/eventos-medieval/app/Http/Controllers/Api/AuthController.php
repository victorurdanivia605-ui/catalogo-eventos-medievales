<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller; use App\Models\ApiToken; use App\Models\User; use Illuminate\Http\Request; use Illuminate\Support\Facades\Hash; use Illuminate\Validation\Rules\Password;
class AuthController extends Controller {
 private function issue(User $user):array { $plain=bin2hex(random_bytes(32)); ApiToken::create(['user_id'=>$user->id,'token_hash'=>hash('sha256',$plain),'name'=>'web']); return ['token'=>$plain,'user'=>$user->only('id','name','email','role')]; }
 public function login(Request $request){ $data=$request->validate(['email'=>['required','email'],'password'=>['required','string']]); $user=User::where('email',$data['email'])->first(); if(!$user || !Hash::check($data['password'],$user->password)) return response()->json(['message'=>'Correo o contraseña incorrectos.'],422); return response()->json($this->issue($user)); }
 public function register(Request $request){ $data=$request->validate(['name'=>['required','string','min:2','max:120'],'email'=>['required','email','max:180','unique:users,email'],'password'=>['required',Password::min(8)->letters()->numbers()]]); $user=User::create([...$data,'role'=>'attendee']); return response()->json($this->issue($user),201); }
 public function logout(Request $request){ ApiToken::where('token_hash',hash('sha256',$request->bearerToken()))->delete(); return response()->json(['message'=>'Sesión cerrada.']); }
 public function me(Request $request){ return response()->json(['user'=>$request->user()->only('id','name','email','role')]); }
 public function createOrganizer(Request $request){ $data=$request->validate(['name'=>['required','string','min:2','max:120'],'email'=>['required','email','max:180','unique:users,email'],'password'=>['required',Password::min(8)->letters()->numbers()]]); $user=User::create([...$data,'role'=>'organizer']); return response()->json(['message'=>'Organizador creado.','user'=>$user->only('id','name','email','role')],201); }
}