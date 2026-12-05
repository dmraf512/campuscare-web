<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CampusCare') — CampusCare</title>
    <meta name="description" content="CampusCare — Platform pengelolaan fasilitas dan layanan kampus.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f7f8] text-slate-800 antialiased">
    @yield('content')
</body>
</html>
