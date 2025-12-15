<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PupukStore</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Welcome to PupukStore</h1>
        <p>Explore our products or login to manage them.</p>
        @guest
            <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
        @endguest
    </div>
</body>
</html>
