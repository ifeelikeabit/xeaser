@extends('particular.master')

@section('title',"$user->email"." profile page")
@section('name',"$user->email")


@section('content')
    <div class="container mx-auto p-6">
        <div class="max-w-sm mx-auto bg-white rounded-lg shadow-lg overflow-hidden">
            <!-- Profil Resmi -->
            <div class="relative h-48 bg-gray-200">
                <img class="w-full h-full object-cover" src="{{ $user->profile_picture_url ?? asset('images/default-profile.png') }}" alt="Profil Resmi">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-4">
                    <h2 class="text-xl font-semibold text-white">{{ $user->name }}</h2>
                    <p class="text-sm text-white">{{ $user->email }}</p>
                </div>
            </div>
        
            <!-- Hakkında Bilgiler -->
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Hakkında</h3>
                <p class="text-gray-600">{{ $user->bio ?? 'Bu kullanıcı hakkında herhangi bir bilgi bulunmamaktadır.' }}</p>
            </div>
        
            <!-- Yazarın Blog Sayfasına Git -->
            <div class="p-4 bg-gray-100">
                <a href="{{ route('blog.author', $user->email) }}" class="text-indigo-600 hover:text-indigo-800">Yazarın Bloglarına Git</a>
            </div>
        </div>
        
    </div>
@endsection
