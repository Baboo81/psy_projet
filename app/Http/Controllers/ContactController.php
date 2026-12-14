<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        /**
         * Récupération des données de contact.
         */
        $contactData = require app_path('Data/contact.php');

        /**
         * Transmission des données à la vue.
         */
        return view('contact', compact('contactData'));
    }
}
