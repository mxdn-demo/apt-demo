document.querySelectorAll('p:not(:has([name="type_val"]))').forEach(function(item){
    item.style.display = 'none';
});

document.querySelector('[name="type_val"]').addEventListener('change', function(event){
    let selValue = event.target.value;
    document.querySelectorAll('input').forEach(
        function(item){
            if (item.name.endsWith('_' + selValue)) {
                item.parentElement.style.display = 'block';
            } else {
                item.parentElement.style.display = 'none';
            }
        })
});