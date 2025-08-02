<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('/style/style.css') }}">

    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <nav class="app_header">
        <p class="app_title">XEASER</p>

        <ul class="app_links">
            <li class="app_link"><a href="#">Explore</a></li>
            <li class="app_link"><a href="{{ url('/xeaser/register') }}">Register</a></li>
            <li class="app_link"><a href="{{ url('/xeaser/login') }}">Login</a></li>
        </ul>
    </nav>
    <main>
        {{ session('success') }}
        @yield('content')
   </main>
</body>

</html>
