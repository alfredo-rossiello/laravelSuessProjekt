<?php // Öffnet den PHP-Block (Hypertext Preprocessor)

use Illuminate\Database\Migrations\Migration; // Importiert die Basisklasse für Migrationen
use Illuminate\Database\Schema\Blueprint; // Importiert den Blueprint zum Beschreiben von Tabellenspalten
use Illuminate\Support\Facades\Schema; // Importiert die Schema-Fassade zum Anlegen und Löschen von Tabellen

return new class extends Migration // Gibt eine anonyme Migrationsklasse zurück
{ // Beginn der Klasse
    public function up(): void // up() wird beim Befehl "php artisan migrate" ausgeführt
    { // Beginn der Methode up
        Schema::create('eintraege', function (Blueprint $table) { // Legt die Tabelle "eintraege" an
            $table->id(); // Spalte "id": automatisch hochzählender Primärschlüssel
            $table->string('titel'); // Spalte "titel": kurzer Text (Pflichtfeld)
            $table->text('beschreibung')->nullable(); // Spalte "beschreibung": langer Text, darf leer sein
            $table->boolean('erledigt')->default(false); // Spalte "erledigt": Ja/Nein-Wert, Standard ist "nicht erledigt"
            $table->timestamps(); // Spalten "created_at" und "updated_at" für Erstell- und Änderungszeit
        }); // Ende der Tabellendefinition
    } // Ende der Methode up

    public function down(): void // down() wird beim Zurückrollen der Migration ausgeführt
    { // Beginn der Methode down
        Schema::dropIfExists('eintraege'); // Löscht die Tabelle "eintraege", falls sie existiert
    } // Ende der Methode down
}; // Ende der Migrationsklasse
