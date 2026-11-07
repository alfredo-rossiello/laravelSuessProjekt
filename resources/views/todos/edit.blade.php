@extends('layouts.app')

{{-- titel setzten --}}
@section('titel', 'Aufgabe bearbeiten')

{{-- überschrift setzten --}}
@section('ueberschrift', 'Aufgabe bearbeiten')

@section('inhalt')

    {{-- Formular sendet an aktualisieren() im EintragController --}}
    <form class="karte" method="POST" action="{{ route('todos.update', $eintrag) }}"> 
        @csrf 

        {{-- Simuliert Methode PUT damit Route gefunden wird --}}
        @method('PUT')

        {{-- Bindet die gemeinsamen Formularfelder ein --}}
        @include('todos._formular') 
        <label> {{-- Beschriftung für die Checkbox --}}
            <input type="checkbox" name="erledigt" value="1" {{ old('erledigt', $eintrag->erledigt) ? 'checked' : '' }}> Erledigt {{-- Checkbox für den Status --}}
        </label> {{-- Ende der Beschriftung --}}
        <p class="aktionen"> {{-- Bereich für die Schaltflächen --}}
            <button class="btn" type="submit">Änderungen speichern</button> {{-- Sendet das Formular ab --}}
            <a class="btn btn-grau" href="{{ route('todos.index') }}">Abbrechen</a> {{-- Zurück zur Liste ohne Speichern --}}
        </p> {{-- Ende Schaltflächenbereich --}}
    </form> {{-- Ende des Formulars --}}
@endsection {{-- Ende des Inhaltsbereichs --}}
