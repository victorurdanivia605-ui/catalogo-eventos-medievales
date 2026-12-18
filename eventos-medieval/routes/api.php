<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{AuthController,EventController,RegistrationController};
use App\Http\Middleware\{ApiTokenAuth,OptionalApiTokenAuth,RequireRole};
Route::post('/auth/login',[AuthController::class,'login']); Route::post('/auth/register',[AuthController::class,'register']);
Route::get('/events',[EventController::class,'index']); Route::get('/events/{event}',[EventController::class,'show']);
Route::middleware(OptionalApiTokenAuth::class)->post('/events/{event}/registrations',[RegistrationController::class,'store']);
Route::middleware(ApiTokenAuth::class)->group(function(){
 Route::get('/auth/me',[AuthController::class,'me']); Route::post('/auth/logout',[AuthController::class,'logout']); Route::get('/registrations/mine',[RegistrationController::class,'mine']);
 Route::middleware(RequireRole::class.':admin,organizer')->group(function(){ Route::post('/events',[EventController::class,'store']); Route::put('/events/{event}',[EventController::class,'update']); Route::patch('/events/{event}',[EventController::class,'update']); Route::delete('/events/{event}',[EventController::class,'destroy']); Route::get('/events/{event}/registrations',[RegistrationController::class,'index']); Route::patch('/registrations/{registration}',[RegistrationController::class,'updateStatus']); });
 Route::middleware(RequireRole::class.':admin')->post('/admin/organizers',[AuthController::class,'createOrganizer']);
});