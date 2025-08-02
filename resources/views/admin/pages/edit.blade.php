<h1>Edit Page</h1>

<form action="{{ route('admin.pages.save') }}" method="POST">
    @csrf
    <input type="hidden" name="id" value="{{ $page->id }}">

    <label for="slug">Slug</label>
    <input type="text" name="slug" id="slug" required value="{{ old('slug', $page->slug) }}">
    @error('slug')
        <div style="color: red;">{{ $message }}</div>
    @enderror

    <div id="editor-container">
        <div id="editor"></div>
    </div>

    <textarea name="content" id="blog-data" hidden>{{ old('content', $page->content) }}</textarea>

    <button type="submit">Save</button>
</form>

@if (session('success'))
    <div style="color: green;">
        {{ session('success') }}
    </div>
@endif

<!-- Include Quill.js -->
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

<script>
    // Quill editor'ü başlatıyoruz
    var quill = new Quill('#editor', {
        theme: 'snow',
        placeholder: 'Blog içeriğinizi buraya yazın...',
        modules: {
            toolbar: [
                [{ 'header': '1' }, { 'header': '2' }, { 'font': [] }],
                [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                ['bold', 'italic', 'underline', 'strike'],
                ['link', 'image', 'blockquote'],
                [{ 'align': [] }],
                [{ 'color': [] }, { 'background': [] }],
                ['code-block'],
                ['undo', 'redo']
            ]
        }
    });

    // PHP'den gelen içeriği Quill editörüne yüklemek
    var pageContent = @json($page->content ?? '');
    if (pageContent) {
        quill.root.innerHTML = pageContent;
    }

    // Resim eklemek için fonksiyon
    function insertImage() {
        var imageUrl = prompt('Resmin URL\'sini buraya yapıştırın:');
        if (imageUrl) {
            var range = quill.getSelection();
            quill.insertEmbed(range.index, 'image', imageUrl);
        }
    }

    // Quill editörüne 'image' butonuna tıklandığında custom image eklemesi için event listener ekliyoruz
    var toolbar = quill.getModule('toolbar');
    toolbar.addHandler('image', insertImage);

    // Form gönderildiğinde Quill içeriklerini textarea'ya aktar
    document.querySelector('form').onsubmit = function() {
        var editorContent = quill.root.innerHTML;
        document.querySelector('textarea[name="content"]').value = editorContent;
    };

    document.querySelector('form').onsubmit = function() {
        var editorContent = quill.root.innerHTML;
        
    };

    $(document).ready(function() {
            $('#saveButton').on('click', function() {
              
                var content = $('#textArea').val();

                window.transfer = content;

              
                console.log(window.transfer);

                alert("Veri kaydedildi ve transfer değişkenine aktarıldı!");
            });
        });















</script>
