<?php

use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\EintragController;

// die startseite leitet direkt an die seite /todos weiter
Route::redirect('/', '/todos');

// Liste aller Aufgaben anzeigen
Route::get('/todos', [EintragController::class, 'TODOsAnzeigen'])->name('todos.index'); 
// Formular zum Hinzufügen anzeigen
Route::get('/todos/erstellen', [EintragController::class, 'erstellen'])->name('todos.create'); 
// Neue Aufgabe speichern
Route::post('/todos', [EintragController::class, 'speichern'])->name('todos.store'); 
// Bearbeiten-Formular anzeigen
Route::get('/todos/{eintrag}/bearbeiten', [EintragController::class, 'bearbeiten'])->name('todos.edit'); 
// Geänderte Aufgabe speichern
Route::put('/todos/{eintrag}', [EintragController::class, 'aktualisieren'])->name('todos.update'); 
// Erledigt-Status umschalten
Route::patch('/todos/{eintrag}/umschalten', [EintragController::class, 'umschalten'])->name('todos.toggle'); 
// Aufgabe löschen
Route::delete('/todos/{eintrag}', [EintragController::class, 'loeschen'])->name('todos.destroy');
// Registrierungsseite (optional, noch ohne Logik)
Route::get('/register', [EintragController::class, 'register']); 
