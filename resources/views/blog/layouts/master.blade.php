<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Sayfası</title>
    <link href="https://fonts.googleapis.com/css2?family=Parkinsans:wght@300..800&family=Spicy+Rice&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

   <style>
        body {
            font-family: "Parkinsans", sans-serif;
            background-color: #ffffff; /* Arka plan tamamen beyaz */
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 15px;
            position: relative; /* Navbar'ı sağ üste yerleştirmek için relative position */
        }

        /* Sağ üstteki navigasyon */
        nav {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 10px;
            font-size: 16px;
        }

        nav a:hover {
            text-decoration: underline;
        }

        footer {
            background-color: white; /* Footer beyaz olacak */
            color: #333; /* Yazı rengi koyu */
            text-align: center;
            padding: 10px;
            border-top: 1px solid #ccc; /* Footer'a ince bir üst sınır ekledim */
        }

        .content {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #ffffff; /* İçerik kısmı da beyaz zemin */
            border-radius: 8px;
            box-shadow: none; /* Gölgeleme veya kabartma kaldırıldı */
        }

        .content h1 {
            font-size: 24px;
            text-align: center;
        }

        .content p {
            font-size: 16px;
            line-height: 1.6;
            text-align: justify; /* Yazıyı düzgün şekilde hizalar */
        }
    </style>
</head>
<body>

<header>
    <h1>@yield('name','Blog Name')</h1>
    <nav>
        <a href="{{ route('blog.index') }}">Home</a>
        <a href="{{ route('blog.author',[$blog->author]) }}">Yazar</a>
    </nav>
</header>

<main class="content">
    @yield('content') <!-- İçerik burada görüntülenecek -->
</main>

<footer>
    <p>&copy; 2024 Blog</p>
</footer>

</body>
</html>
