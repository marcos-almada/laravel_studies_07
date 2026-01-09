<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MainController extends Controller
{
    public function nova_pagina(): View
    {
        return view('nova_pagina');
    }

    public function testes(Request $request)
    {
        // dados do usuário autenticado
        // $id = auth()->user()->id;
        // ou
        // $id = $request->user()->id;
        // ou
        $id = Auth::id();

        $username = Auth::user()->email;

        echo "ID do usuário autenticado: " . $id;
        echo "<br>";
        echo "Email do usuário autenticado: " . $username;

    }

    public function nova_pagina_publica()
    {
        // outro método de exemplo
        return view('nova_pagina_publica');
    }
}
