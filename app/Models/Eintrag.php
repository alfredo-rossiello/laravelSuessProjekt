<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; 

// Eintrag erbt alle Datenbankfunktionen von Model
// welche in dem Controller zur Datenspeicherung verwendet werden
class Eintrag extends Model
{
    // Tabellenname muss gesetzt werden sonst wird der Klassenname genommen
    // und in der plural gesetzt (also ein s wird angehängt für den englischen plural)
    protected $table = 'eintraege';

    // Liste der Felder, die per Formular gesetzt werden dürfen
    protected $fillable = [ 
        'titel', 
        'beschreibung',
        'erledigt', 
    ];

    // Wandelt die Werte 0 oder 1 aus der Datenbank in false oder true um
    protected $casts = [ 
        'erledigt' => 'boolean', 
    ];
} 
