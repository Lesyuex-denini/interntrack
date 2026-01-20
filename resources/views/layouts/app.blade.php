<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
</head>
<body>
    <header>
        <h2>InternTrack</h2>
        <nav>
            <a href="{{route('home')}}">Home</a>
            <a href="{{route('about')}}">About</a>
            <a href="{{route('interns.index')}}">Interns</a>
        </nav>
        <hr>
    </header>

    @yield('content')

    <footer>
        <hr>
        <p>&copy; 2026 InternTrack</p>
    </footer>

</body>
</html>