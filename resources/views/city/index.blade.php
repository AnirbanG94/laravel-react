<form action="{{ route('cities.store') }}" method="POST">
    @csrf

    <label for="name">City Name:</label>
    <input type="text" name="name" id="name" class="form-control" required><br><br>

    <label for="state_id">Select State:</label>
    <select name="state_id" id="state_id" class="form-control select2" required>
        <option value="">-- Choose a State --</option>
        @foreach ($states as $state)
        <option value="{{ $state->id }}">{{ $state->name }}</option>
        @endforeach
    </select><br><br>

    <button type="submit" id="btn_id" class="btn btn-primary">Submit</button>
</form>

<!-- Include jQuery and Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Activate Select2 -->
<script>
    $(document).ready(function() {
        $('#state_id').select2({
            placeholder: "Select a state",
            allowClear: true
        });
    });
</script>