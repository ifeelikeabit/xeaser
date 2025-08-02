<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
       <i class="text-[#49c5b6]">    {{ Auth::User()->name  }}'s </i>{{  __("Blog") }}
        </h2>
        <a href="{{ route('blog.create')}}" class="text-blue-600 hover:text-blue-800">{{ __('New Blog') }}</a> | 
    </x-slot>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="min-w-full table-auto">
                        <thead>
                            <tr>
                                <i class="text-green-700">{{ session('success') }}</i>
                                <th class="px-4 py-2 border-b text-sm text-gray-700">Blog Name</th>
                                <th class="px-4 py-2 border-b text-sm text-gray-700 text-right">Actions</th>
                            </tr>

                        </thead>
                        <tbody>
                            
                            @foreach ($blogs as $blog)
                                <tr>
                                    
                                    <td class="px-4 py-2 border-b text-sm text-gray-700">{{ $blog->name }}  </td>
                                    <td class="px-4 py-2 border-b text-sm text-gray-700 text-right">


                                    <form action="{{ route('blog.edit') }}" method="POST">
                                            @csrf 
                                            <input type="hidden" name="id" value="{{ $blog->id }}">
                                            <button type="submit" class="text-blue-800">Edit</button>
                                        </form>
                                        <a href="{{ route('blog.get', [$blog->author, $blog->id]) }}" class="text-blue-600 hover:text-blue-800">{{ __('View') }}</a>|
                                       <a href=""></a> <form action="{{ route('blog.delete') }}" method="POST">
                                            @csrf
                                            @method('DELETE') 
                                            <input type="hidden" name="author" value="{{ $blog->author }}">
                                            <input type="hidden" name="id" value="{{ $blog->id }}">
                                            <button type="submit" class="text-red-800">Delete</button>
                                        </form>

                                    </td>
                                    
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
</x-app-layout>
