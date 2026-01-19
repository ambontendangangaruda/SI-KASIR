<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Kasir' }}</title>

    {{-- CSS custom --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    {{-- Konten Halaman --}}
    @yield('content')

    {{-- JS custom --}}
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
