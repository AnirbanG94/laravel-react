<form action="{{ route('countries.create') }}" method="POST">
    @csrf
    <label>Country Name:</label>
    <input type="text" name="country_name" value=""><br><br>

    <label>Country Code:</label>
    <input type="text" name="country_code" value=""><br><br>

    <button type="submit" id="btn_id">Submit</button>
</form>