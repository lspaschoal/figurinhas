<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('assets/css/reset.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <title>@yield('title')</title>
</head>
<body>
    @yield('content')
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
