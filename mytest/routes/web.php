<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;


//Route::get('/', function () {
    //return view('welcome');
//});

/*Route::get("me",function (){
    return response("hello jhon");
});*/

//Route::get('me',[UserContr/oller::class,'me']);
//Route::get('greet/{name}/{title?}',[UserController::class,'greet']);

//Route::get('/products/print',[UserController::class,'printProducts']);
//Route::get('api/person',[UserController::class,'person']);

Route::get('/',[HomeController::class,'homepage']);

Route::post('/',[HomeController::class,'homepagePost']);




//Route::view("/", "demo.index");
