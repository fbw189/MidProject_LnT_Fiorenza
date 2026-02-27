<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <style>
        body{
            background:linear-gradient(to right, #b2d6ed, #ffffff)
        }
        .h6{
            font-size:20px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-dark mb-4">
       <div class="container">
            <a class="navbar-brand" href="/books">PT Londo Bell</a>
       </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>