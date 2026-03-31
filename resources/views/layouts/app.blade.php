<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'BookVerse - Your Digital Reading Universe')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #f0fdf4 0%, #ecfeff 100%);
            min-height: 100vh;
        }
    </style>
</head>
<body class="min-h-screen">

  

    <main class="w-full">
        @yield('content')
    </main>

</body>
</html>
