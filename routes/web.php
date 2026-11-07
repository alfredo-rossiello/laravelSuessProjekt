<?php // Öffnet den PHP-Block (Hypertext Preprocessor)

use Illuminate\Support\Facades\Route; // Importiert die Route-Fassade zum Definieren von Adressen
use App\Http\Controllers\EintragController; // Importiert den Controller, an den die Anfragen gehen

Route::redirect('/', '/todos'); // Die Startseite leitet direkt auf die TODO-Liste weiter

Route::get('/todos', [EintragController::class, 'TODOsAnzeigen'])->name('todos.index'); // Liste aller Aufgaben anzeigen
Route::get('/todos/erstellen', [EintragController::class, 'erstellen'])->name('todos.create'); // Formular zum Hinzufügen anzeigen
Route::post('/todos', [EintragController::class, 'speichern'])->name('todos.store'); // Neue Aufgabe speichern
Route::get('/todos/{eintrag}/bearbeiten', [EintragController::class, 'bearbeiten'])->name('todos.edit'); // Bearbeiten-Formular anzeigen
Route::put('/todos/{eintrag}', [EintragController::class, 'aktualisieren'])->name('todos.update'); // Geänderte Aufgabe speichern
Route::patch('/todos/{eintrag}/umschalten', [EintragController::class, 'umschalten'])->name('todos.toggle'); // Erledigt-Status umschalten
Route::delete('/todos/{eintrag}', [EintragController::class, 'loeschen'])->name('todos.destroy'); // Aufgabe löschen

Route::get('/register', [EintragController::class, 'register']); // Registrierungsseite (optional, noch ohne Logik)
