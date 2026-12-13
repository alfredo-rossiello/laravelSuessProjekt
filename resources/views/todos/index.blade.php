{{-- Nutzt das gemeinsame Seitenlayout --}}
@extends('layouts.app')

@section('ueberschrift', 'Meine TODO-Liste')

@section('inhalt')
    {{-- Link zum Formular für neue Aufgaben --}}
    <p><a class="btn" href="{{ route('todos.create') }}">Neue Aufgabe</a></p>

    {{-- Schleife über alle Einträge; @empty greift bei leerer Liste --}}
    @forelse ($eintraege as $eintrag)

        {{-- Karte; Klasse "erledigt" wenn Aufgabe fertig --}}
        <div class="karte {{ $eintrag->erledigt ? 'erledigt' : '' }}">
            <div class="zeile"> 
                <div>

                    {{-- Titel (automatisch gegen Schadcode escaped) --}}
                    <div class="titel">
                        {{ $eintrag->titel }}
                    </div>

                    {{-- Beschreibung nur anzeigen, wenn vorhanden --}}
                    @if ($eintrag->beschreibung)
                        <p class="beschreibung">
                            {{ $eintrag->beschreibung }}
                        </p>
                    @endif

                </div>

                <div class="aktionen">

                    {{-- Formular zum Umschalten des Status --}}
                    <form method="POST" action="{{ route('todos.toggle', $eintrag) }}">
                        @csrf 

                        {{-- wird gebraucht weil html-formulare nur get und post unterstützen-- }}
                        @method('PATCH')
                        <button class="btn btn-grau" type="submit">
                            {{ $eintrag->erledigt ? 'Öffnen' : 'Erledigt' }}
                        </button>
                    </form> 
                    
                    <a class="btn" href="{{ route('todos.edit', $eintrag) }}">
                        Bearbeiten
                    </a>

                    {{-- Löschformular mit Rückfrage --}}
                    <form method="POST" action="{{ route('todos.destroy', $eintrag) }}" onsubmit="return confirm('Wirklich löschen?')"> 
                        @csrf
                        {{-- Simuliert die HTTP-Methode DELETE --}}
                        @method('DELETE')
                        <button class="btn btn-rot" type="submit">
                            Löschen
                        </button>
                    </form>

                </div>
            </div> 
        </div> 

    {{-- Wird angezeigt, wenn keine Einträge existieren --}}
    @empty 
        <div class="karte">
            Noch keine Aufgaben vorhanden.
        </div>
    @endforelse

@endsection 
