<h1>Create Page
</h1>


<form action="{{ route('admin.pages.store') }}" method="POST">
    @csrf
    <label for="">Slug</label>
    <input type="text" name="slug" required value="{{ old('slug') }}" />
    @error('slug')
        <div style="color: red;">{{ $message }}</div>
    @enderror
        <x-md-editor />
        <textarea name="content" id="blog-data" hidden>{{ old('content') }}</textarea>

    <button type="submit">Save</button>
</form>
@if (session('success'))
    <div style="color: green;">
        {{ session('success') }}
    </div>
@endif