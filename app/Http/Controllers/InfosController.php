<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class InfosController extends Controller
{
    public function show(): View
    {
        /**
         * Récupération des datas depuis le fichier : App/Data/infos.php
         */
        $infosData = require app_path('Data/infos.php');

        /**
         *  On retourne la vue avec les datas :
         */
        return view('infos', compact('infosData'));
    }
}
