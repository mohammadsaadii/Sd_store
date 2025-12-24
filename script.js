$(document).ready(function() {
    $('#searchInput').on('input', function() {
        var searchValue = $(this).val();
        
        if (searchValue.length >= 1) { // Perform search only if at least 3 characters are entered
            $.ajax({
                url: 'search.php',
                method: 'POST',
                data: { search: searchValue },
                success: function(data) {
                    $('#searchResults').html(data); 
                }
            });
        } else {
            $('#searchResults').empty();
        }
    });
});