@extends('layouts.app') {{-- Nutzt das gemeinsame Seitenlayout --}}

@section('ueberschrift', 'Meine TODO-Liste') {{-- Setzt die Überschrift im Layout --}}

@section('inhalt') {{-- Beginn des Inhaltsbereichs --}}
    <p><a class="btn" href="{{ route('todos.create') }}">+ Neue Aufgabe</a></p> {{-- Link zum Formular für neue Aufgaben --}}

    @forelse ($eintraege as $eintrag) {{-- Schleife über alle Einträge; @empty greift bei leerer Liste --}}
        <div class="karte {{ $eintrag->erledigt ? 'erledigt' : '' }}"> {{-- Karte; Klasse "erledigt" wenn Aufgabe fertig --}}
            <div class="zeile"> {{-- Zeile mit Text links und Schaltflächen rechts --}}
                <div> {{-- Textbereich --}}
                    <div class="titel">{{ $eintrag->titel }}</div> {{-- Titel (automatisch gegen Schadcode escaped) --}}
                    @if ($eintrag->beschreibung) {{-- Beschreibung nur anzeigen, wenn vorhanden --}}
                        <p class="beschreibung">{{ $eintrag->beschreibung }}</p> {{-- Beschreibungstext --}}
                    @endif {{-- Ende der Beschreibungsprüfung --}}
                </div> {{-- Ende Textbereich --}}
                <div class="aktionen"> {{-- Bereich für die Schaltflächen --}}
                    <form method="POST" action="{{ route('todos.toggle', $eintrag) }}"> {{-- Formular zum Umschalten des Status --}}
                        @csrf {{-- Schutz vor Cross-Site-Request-Forgery (CSRF) --}}
                        @method('PATCH') {{-- Simuliert die HTTP-Methode PATCH --}}
                        <button class="btn btn-grau" type="submit">{{ $eintrag->erledigt ? 'Öffnen' : 'Erledigt' }}</button> {{-- Beschriftung je nach Status --}}
                    </form> {{-- Ende Umschalt-Formular --}}
                    <a class="btn" href="{{ route('todos.edit', $eintrag) }}">Bearbeiten</a> {{-- Link zum Bearbeiten --}}
                    <form method="POST" action="{{ route('todos.destroy', $eintrag) }}" onsubmit="return confirm('Wirklich löschen?')"> {{-- Löschformular mit Rückfrage --}}
                        @csrf {{-- Schutz vor Cross-Site-Request-Forgery (CSRF) --}}
                        @method('DELETE') {{-- Simuliert die HTTP-Methode DELETE --}}
                        <button class="btn btn-rot" type="submit">Löschen</button> {{-- Löschen-Schaltfläche --}}
                    </form> {{-- Ende Löschformular --}}
                </div> {{-- Ende Schaltflächenbereich --}}
            </div> {{-- Ende der Zeile --}}
        </div> {{-- Ende der Karte --}}
    @empty {{-- Wird angezeigt, wenn keine Einträge existieren --}}
        <div class="karte">Noch keine Aufgaben vorhanden.</div> {{-- Hinweis bei leerer Liste --}}
    @endforelse {{-- Ende der Schleife --}}
@endsection {{-- Ende des Inhaltsbereichs --}}
