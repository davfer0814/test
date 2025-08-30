<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ControllerArticle extends Controller
{
    //
    public function show($id){
        return view('article', ['id'=>$id]);
    }
}
