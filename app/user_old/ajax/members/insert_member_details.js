$(document).ready(function () {
    $('#addMember').on('submit', function (event) {
        event.preventDefault();

        var formData = new FormData(this);

        $.ajax({
            url: 'actions/insert_member_details.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                // Handle success
                alert('Member added successfully');
                console.log(response);
                // Optionally, reset the form
                $('#addMember')[0].reset();
            },
            error: function (xhr, status, error) {
                // Handle error
                alert('Failed to add member');
                console.error(error);
            }
        });
    });
});

$(document).ready(function () {
    $('#member_state').change(function () {
        var state_id = $(this).val();

        // AJAX request to fetch cities based on selected state
        $.ajax({
            url: 'get_cities.php', // PHP script to fetch cities based on state_id
            type: 'POST',
            data: { state_id: state_id },
            dataType: 'json',
            success: function (response) {
                // Clear existing options
                $('#member_city').empty();

                // Add default option
                $('#member_city').append('<option value="">Select City</option>');

                // Add fetched cities to dropdown
                $.each(response, function (index, city) {
                    $('#member_city').append('<option value="' + city.id + '">' + city.name + '</option>');
                });
            },
            error: function (xhr, status, error) {
                console.error('Error fetching cities:', error);
            }
        });
    });
});