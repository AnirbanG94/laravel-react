<!-- resources/views/locations/index.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Country State City Dropdown + CRUD (AJAX)</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<h2>Dependent Dropdowns with CRUD (AJAX)</h2>

<select id="country">
    <option value="">Select Country</option>
    @foreach($countries as $country)
        <option value="{{ $country->id }}">{{ $country->country_name }}</option>
    @endforeach
</select>

<select id="state">
    <option value="">Select State</option>
</select>

<select id="city">
    <option value="">Select City</option>
</select>

<hr>

<!-- Add City -->
<h3>Add City</h3>
<form id="cityForm">
    <input type="text" name="name" placeholder="City Name" required>
    <select name="state_id" id="stateDropdownForCity" required>
        <option value="">Select State</option>
        @foreach(\App\Models\State::all() as $state)
            <option value="{{ $state->id }}">{{ $state->name }}</option>
        @endforeach
    </select>
    <button type="submit">Add</button>
</form>

<hr>

<h3>City List</h3>
<div id="cityList"></div>

<script>
$(document).ready(function () {
    // Setup CSRF Token
    $.ajaxSetup({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
    });

    // Load States when Country changes
    $('#country').on('change', function () {
        var country_id = $(this).val();
        $('#state').html('<option value="">Select State</option>');
        $('#city').html('<option value="">Select City</option>');
        if (country_id) {
            $.get('/get-states/' + country_id, function (data) {
                $.each(data, function (i, state) {
                    $('#state').append('<option value="'+state.id+'">'+state.name+'</option>');
                });
            });
        }
    });

    // Load Cities when State changes
    $('#state').on('change', function () {
        var state_id = $(this).val();
        $('#city').html('<option value="">Select City</option>');
        if (state_id) {
            $.get('/get-cities/' + state_id, function (data) {
                $.each(data, function (i, city) {
                    $('#city').append('<option value="'+city.id+'">'+city.name+'</option>');
                });
            });
        }
    });

    // Fetch All Cities
    fetchCities();
    function fetchCities() {
        $.get('/fetch-cities', function (cities) {
            let html = '<table border="1" cellpadding="5"><tr><th>ID</th><th>City</th><th>State</th><th>Country</th><th>Action</th></tr>';
            $.each(cities, function (i, city) {
                html += `
                    <tr data-id="${city.id}">
                        <td>${city.id}</td>
                        <td><input type="text" class="cityName" value="${city.name}"></td>
                        <td>${city.state.name}</td>
                        <td>${city.state.country.name}</td>
                        <td>
                            <button class="updateBtn">Update</button>
                            <button class="deleteBtn">Delete</button>
                        </td>
                    </tr>`;
            });
            html += '</table>';
            $('#cityList').html(html);
        });
    }

    // Add City
    $('#cityForm').submit(function (e) {
        e.preventDefault();
        let formData = $(this).serialize();

        $.post('/store-city', formData, function (res) {
            if (res.success) {
                alert('City Added');
                $('#cityForm')[0].reset();
                fetchCities();
            }
        });
    });

    // Update City
    $(document).on('click', '.updateBtn', function () {
        let row = $(this).closest('tr');
        let id = row.data('id');
        let name = row.find('.cityName').val();

        $.ajax({
            url: '/update-city/' + id,
            type: 'PUT',
            data: { name: name },
            success: function (res) {
                if (res.success) {
                    alert('City Updated');
                    fetchCities();
                }
            }
        });
    });

    // Delete City
    $(document).on('click', '.deleteBtn', function () {
        if (!confirm('Are you sure?')) return;
        let id = $(this).closest('tr').data('id');

        $.ajax({
            url: '/delete-city/' + id,
            type: 'DELETE',
            success: function (res) {
                if (res.success) {
                    alert('City Deleted');
                    fetchCities();
                }
            }
        });
    });
});
</script>

</body>
</html>
