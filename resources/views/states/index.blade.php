<form action="{{ route('states.create') }}" method="POST">
    @csrf
    <label>State Name:</label>
    <input type="text" name="name" value=""><br><br>

    <label for="country_id">Select Country:</label>
    <select name="country_id" id="country_id" class="form-control select2" required>
        <option value="">-- Choose a Country --</option>
        @foreach ($countries as $country)
        <option value="{{ $country->id }}">{{ $country->country_name }}</option>
        @endforeach
    </select>

    <button type="submit" id="btn_id">Submit</button>
</form>

<!-- Include jQuery and Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Activate Select2 -->
<script>
    $(document).ready(function() {
        $('#country_id').select2({
            placeholder: "Select a country",
            allowClear: true
        });
    });
</script>