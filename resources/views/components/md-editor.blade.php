<div id="editor-container">
    <div id="editor"></div>
</div>

<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

<script>
    // Quill editörünü başlatıyoruz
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

    // PHP'den gelen içerik varsa, Quill editörüne yükleyelim
    var pageContent = @json($page->content ?? '');
    
    // Eğer içerik varsa, Quill editörüne yükle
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
</script>
