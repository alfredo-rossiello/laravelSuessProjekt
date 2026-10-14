<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnmeldeController extends Controller
{
    // funktion für die Anzeige der TODO liste
    public function TODOsAnzeigen() {
        // return view();
    }


    // zurück geben von registrierungsseite
    public function register() {
        return view('register');
    }
}
