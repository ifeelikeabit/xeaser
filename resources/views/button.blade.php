
<form action="{{ route('listen') }}" method="POST">
    @csrf
<input type="text" name="text" class="text">
<button class="button">Güncelle</button>
</form>