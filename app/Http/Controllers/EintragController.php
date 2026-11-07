<?php

namespace App\Http\Controllers; 

use App\Models\Eintrag; 
// Importiert die Request-Klasse für Formulardaten
use Illuminate\Http\Request; 

class EintragController extends Controller
{
    // Funktion für die Anzeige der TODO-Liste
    public function TODOsAnzeigen() 
    {
        // Holt alle Einträge: offene zuerst, dann neueste zuerst
        $eintraege = Eintrag::orderBy('erledigt')->latest()->get(); 
        // Übergibt die Einträge an die View "todos/index"
        return view('todos.index', compact('eintraege')); 
    }

    // Zeigt das leere Formular zum Hinzufügen
    public function erstellen()
    { 
        // Gibt die View mit dem Formular zurück
        return view('todos.create'); 
    }

    // Nimmt die Formulardaten entgegen und speichert einen neuen Eintrag
    public function speichern(Request $request)
    {
        // Prüft die Eingaben; bei Fehlern geht es automatisch zurück zum Formular
        $daten = $request->validate([ 
            // titel des todos ist verpflichtend
            'titel' => 'required|string|max:255',
            // beschreibung ist optional
            'beschreibung' => 'nullable|string|max:1000', 
        ]);

        // speichert daten in datenbank
        Eintrag::create($daten); 
        // zurückleitung zur Hauptseite mit einer Meldung
        return redirect()->route('todos.index')->with('erfolg', 'Aufgabe wurde hinzugefügt.');
    }

    // Zeigt das Formular zum Bearbeiten eines vorhandenen Eintrags(anhand von id in url)
    public function bearbeiten(Eintrag $eintrag) 
    { 
        // Übergibt den Eintrag an die Bearbeiten-View
        return view('todos.edit', compact('eintrag')); 
    } 

    // Speichert die geänderten Daten eines Eintrags
    public function aktualisieren(Request $request, Eintrag $eintrag) 
    {
        // überprüfung der Eingaben auf gültigkeit
        $daten = $request->validate([ 
            'titel' => 'required|string|max:255',
            'beschreibung' => 'nullable|string|max:1000',
        ]);

        // Liest checkbox aus, spalte erledigt in Datenbank ist entweder 0 oder 1
        $daten['erledigt'] = $request->boolean('erledigt');
        // Aktualisiert den Datensatz in der Datenbank
        $eintrag->update($daten); 
        // zurück zur hauptseite
        return redirect()->route('todos.index')->with('erfolg', 'Aufgabe wurde gespeichert.');
    }

    // Wechselt den Status zwischen erledigt und offen anhand von id
    public function umschalten(Eintrag $eintrag)
    {
        // Kehrt den aktuellen Status um, erledigt muss dabei nicht definiert werden weil
        // jede Spalte auch als eigenschaft bereit gestellt wird (Model)
        $eintrag->update(['erledigt' => ! $eintrag->erledigt]); 
        return redirect()->route('todos.index');
    }

    // Löscht einen Eintrag anhand der id
    public function loeschen(Eintrag $eintrag)
    {
        $eintrag->delete();
        return redirect()->route('todos.index')->with('erfolg', 'Aufgabe wurde gelöscht.'); 
    }


    // optionale funktion für registrierungsseite
    public function register()
    { 
        return view('register');
    }
}
