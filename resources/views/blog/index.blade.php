@extends('particular.master')
@section('background',asset('images/homebg.jpg'))
@section('name','Xblog')
@section('subname','Share your idea\'s')
@section('content')

   <div class="flex flex-row justify-between">
    <div class="col-md-10 col-lg-8 col-xl-7">
        
        @foreach ($blogs as $blog)
        <div class="post-preview">
            <a href="{{ route('blog.get', [$blog->author, $blog->id]) }}">
                <h2 class="post-title">{{ $blog->name }}</h2>
                <h3 class="post-subtitle">{{ Str::limit($blog->data, 100)}}</h3>
            </a>
            <p class="post-meta">
                Posted by
                <a href="{{ route('blog.author',$blog->author)}}">{{ $blog->author }}</a>
                on{{ $blog->created_at->format('F d, Y') }}
            </p>
        </div>
        @endforeach
        <!-- Pager-->
        <div class="d-flex justify-content-end mb-4"><a class="btn btn-primary text-uppercase" href="#!">Older Posts
                →</a></div>
    </div>
    
       <div>
      @include('blog.widgets.authors')
       </div>
    
   </div>
  
@endsection
