<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ParameterController extends Controller
{
    public function show($id){
        return 'Hello'. $id;
    }
}
