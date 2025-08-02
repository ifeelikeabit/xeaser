
<p>{{ $data }}</p>


<script>
   var dataFromServer = @json($data);

  
    localStorage.setItem('savedData', dataFromServer);

  
    console.log('Saved Data:', localStorage.getItem('savedData'));
</script>