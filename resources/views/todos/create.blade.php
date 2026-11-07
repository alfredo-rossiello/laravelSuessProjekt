@extends('layouts.app')

{{-- Setzt titel --}}
@section('titel', 'Neue Aufgabe')

{{-- Setzt Überschrift --}}
@section('ueberschrift', 'Neue Aufgabe') 

@section('inhalt') 
    {{-- POST-Request an speichern() --}}
    <form class="karte" method="POST" action="{{ route('todos.store') }}"> 
        
        {{-- Schutz vor Cross-Site-Request-Forgery (CSRF) --}}
        @csrf 

        {{-- Bindet die gemeinsamen Formularfelder ein --}}
        @include('todos._formular') 

        {{-- Bereich für die Buttons --}}
        <p class="aktionen"> 

            {{-- Sendet Formular ab --}}
            <button class="btn" type="submit">Speichern</button> 

            {{-- Zurück zur Liste --}}
            <a class="btn btn-grau" href="{{ route('todos.index') }}">Abbrechen</a> 
        </p>
    </form>
@endsection
