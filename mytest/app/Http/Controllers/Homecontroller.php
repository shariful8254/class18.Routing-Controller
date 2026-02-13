<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use function Termwind\render;

class Homecontroller extends Controller
{
  function homepage(Request $request)
  {
    return view("demo.index");
  }

  function homepagePost(Request $request){
  $name = $request->input("name");
  $email = $request->input("email");
  $data = [
      "name"=>$name,
      "email"=>$email

  ];
return response($data);


  }


}
