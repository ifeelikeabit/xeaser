<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Yeni Blog Yazısı</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS (veya kendi stiliniz) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-50">

    <div class="min-h-screen flex flex-col bg-gray-50 py-12 px-6 sm:px-0">
        <div class="w-full sm:max-w-3xl mx-auto bg-white shadow-lg rounded-lg p-8">
            <h2 class="text-3xl font-semibold text-center text-gray-800 mb-6">Yeni Blog Yazısı Oluştur</h2>

            <form method="POST" action="{{ route('blog.store') }}">
                @csrf

                <!-- Blog Başlık -->
                <div class="mb-6">
                    <x-input-label for="name" :value="__('Blog Başlığı')" />
                    <x-text-input 
                        id="name"
                        class="block mt-1 w-full p-3 border-2 rounded-md" 
                        type="text" 
                        name="name" 
                        :value="old('name')" 
                        required 
                        autofocus
                    />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Blog İçeriği (Quill Editor) -->
                <div class="mb-6">
                    <x-input-label for="data" :value="__('Blog İçeriği')" />
                    <x-md-editor />
                    <textarea name="data" id="blog-data" class="hidden"></textarea>
                    <x-input-error :messages="$errors->get('data')" class="mt-2" />
                </div>

                <!-- Gönder Butonu -->
                <div class="flex justify-center mt-6">
                    <x-primary-button class="w-full py-3">
                        {{ __('Blogu Yayınla') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
