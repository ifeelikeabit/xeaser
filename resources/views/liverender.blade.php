<div id="text"></div>

<script>
     document.addEventListener('DOMContentLoaded', function() {

            var savedData = localStorage.getItem('savedData');
            var dataDisplay = document.getElementById('text');
            dataDisplay.innerHTML = savedData;
        });

        function update(){
           var data = localStorage.getItem('savedData');
           document.getElementById('text').innerHTML = data;

        }
        setInterval(update, 500); 


</script>

