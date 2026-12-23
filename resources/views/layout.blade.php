<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield("pageTitle")</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">

    @include("navigation")

    <main class="flex-grow-1">
        @yield("pageContent")
    </main>

    @yield("contactFrom")

    @include("footer")
    
</body>
</html>