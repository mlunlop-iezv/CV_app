<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumno; 

class MainController extends Controller
{

    public function index()
    {
        $alumnos = Alumno::all();

        return view('main.index', ['alumnos' => $alumnos]);
    }
}