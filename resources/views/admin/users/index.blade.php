<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Users') }} 
           <i class="text-red">{{ session('success') }}</i> 
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __('You can manage and create users on this page') }}
                    <span class="px-4 py-2 border-b text-sm text-gray-700">
                        <a href="{{ route('admin.users.create') }}" class="text-blue-600 hover:text-blue-800">{{ __('New User') }}</a> | 
                    </span>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="min-w-full table-auto border-collapse">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 border-b text-left text-sm font-semibold text-gray-700">{{ __('Name') }}</th>
                                <th class="px-4 py-2 border-b text-left text-sm font-semibold text-gray-700">{{ __('Email') }}</th>
                                <th class="px-4 py-2 border-b text-left text-sm font-semibold text-gray-700">{{ __('Role') }}</th>
                                <th class="px-4 py-2 border-b text-left text-sm font-semibold text-gray-700">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td class="px-4 py-2 border-b text-sm text-gray-700">{{ $user->name }}</td>
                                    <td class="px-4 py-2 border-b text-sm text-gray-700">{{ $user->email }}</td>
                                    <td class="px-4 py-2 border-b text-sm text-gray-700">{{ $user->role }}</td>
                                    <td class="px-4 py-2 border-b text-sm text-gray-700">
                                        <a href="{{ route('profile.edit', $user->id) }}" class="text-blue-600 hover:text-blue-800">{{ __('Edit') }}</a> | 
                                        {{-- <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">{{ __('Delete') }}</button>
                                        </form> --}}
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
