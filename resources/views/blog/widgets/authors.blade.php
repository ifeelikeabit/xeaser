@isset($authors)
<div class="bg-white p-6">
    <h2 class="text-xl font-semibold text-gray-800 mb-4 ">Authors</h2>
    <div class="underline w-full flex flex-col justify-center ">
        @foreach($authors as $author)
       
            <a href="{{ route('blog.author' ,[$author->email]) }}"><div class="text-lg text-gray-700 w-20 text-left "> {{ $loop->index+1}}|{{ $author->name }}</div>  </a>
        @endforeach
    </div>
</div>
@endisset