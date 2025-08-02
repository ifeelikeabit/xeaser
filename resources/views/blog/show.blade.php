
@extends('blog.layouts.master') <!-- Layout dosyasını kullanıyoruz -->
@section('name',$blog->name )</h1> <!-- Başlık kısmı -->
@section('content')
    <div class="content">
      
        <div>
            {!! html_entity_decode($blog->data) !!} <!-- Blog içeriği burada gösterilecek -->
        </div>
    </div>
@endsection