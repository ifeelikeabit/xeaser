@extends('particular.master')

@section('title',$user->name)
@section('name',$user->name)
@section('subname',$user->email)

@section('content')
    <div class="container mt-5">
        <div class="row">
            <!-- Yazar Bilgisi -->
            <div class="col-md-4">
                <div class="author-profile">
                    <h2>{{ $user->name }}</h2>
                    <p><strong>Email: </strong>{{ $user->email }}</p>
                    <p><strong>Hakkında: </strong>{{ $user->bio ?? 'Yazar hakkında bilgi bulunmamaktadır.' }}</p>
                </div>
            </div>

            <!-- Yazarın Blog Yazıları -->
            <div class="col-md-8">
                <h3>Yazarın Blog Yazıları</h3>
                @forelse ($blogs as $blog)
                    <div class="post-preview">
                        <a href="{{ route('blog.get', [$blog->author, $blog->id]) }}">
                            <h2 class="post-title">{{ $blog->name }}</h2>
                        </a>
                        <p class="post-meta">
                            Yazar: <a href="#">{{ $blog->author }}</a>
                            | <a href="{{ route('blog.get', [$blog->author, $blog->id]) }}">{{ $blog->created_at->format('F d, Y') }}</a>
                        </p>
                    </div>
                    <hr class="my-4" />
                @empty
                    <p>Bu yazarda herhangi bir blog bulunmamaktadır.</p>
                @endforelse

                <!-- Pager-->
                <div class="d-flex justify-content-end mb-4">
                    <!-- Eğer daha fazla sayfa varsa burada geçiş linki ekleyebilirsiniz -->
                    <a class="btn btn-primary text-uppercase" href="#!">Eski Yazılar →</a>
                </div>
            </div>
        </div>
    </div>
@endsection
