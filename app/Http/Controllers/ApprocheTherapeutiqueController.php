<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ApprocheTherapeutiqueController extends Controller
{
    public function show(): View
    {
        /**
         * Récupération des datas depuis le fichier : App/Data/approche_therapeutique.php
         */
        $approcheTherapeutique = require app_path('Data/approche_therapeutique.php');

        /**
         *  On retourne la vue avec les datas :
         */
        return view('approche_therapeutique', compact('approcheTherapeutique'));
    }
}
