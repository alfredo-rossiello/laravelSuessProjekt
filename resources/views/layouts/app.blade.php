<!DOCTYPE html> 
<html lang="de"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Seitentitel; Unterseiten können ihn überschreiben --}}
    <title>@yield('titel', 'TODO-Liste')</title> 

    {{-- bindet todo.css aus public/css/todo.css ein --}}
    <link rel="stylesheet" href="{{ asset('css/todo.css') }}"> 
</head>

<body>
    <div class="container">
        {{-- Überschrift von Unterseite --}}
        <h1>@yield('ueberschrift')</h1> 

        {{-- prüfung ob session gesetzt wurde --}}
        @if (session('erfolg')) 
            <div class="meldung">{{ session('erfolg') }}</div> 
        @endif 

        {{-- platz für den inhalt der unterseite --}}
        @yield('inhalt') 
    </div> 
</body>
</html>
