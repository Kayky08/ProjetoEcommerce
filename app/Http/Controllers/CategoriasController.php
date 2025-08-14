<?php

namespace App\Http\Controllers;

use App\Models\Categorias;
use Illuminate\Http\Request;

class CategoriasController extends Controller
{
    public function listar(){
        $categorias = Categorias::all();

        return view('home', ['categorias' => $categorias]);
    }
}
