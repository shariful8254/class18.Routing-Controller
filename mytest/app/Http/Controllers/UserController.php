<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use phpDocumentor\Reflection\DocBlock\Tags\Return_;

class UserController extends Controller
{
    function me()
    {
     return response("Hello, this is me");

    }

    function greet(Request $request,$name,$title='mr.')
    {
      return response("Greeting {$title} , {$name}  ");
    }

    function printProducts(Request $request)
    {
        $perpage = $request->query("perpage","10");
        //$page = $request->query("page","1");
        //$format = $request->query("format","pdf");
     //$format = $request->query("format","csv");
   //return response("printing in {$perpage} format");

    }
 function person(Request $request){
        $person= [
           "name"=>"sharif",
           "age"=>12,
           "gender"=>"male",

        ];
      return response($person)  ;

 }







}
