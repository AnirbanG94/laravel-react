<!DOCTYPE html>
<html>

<head>
    <title>Add Test Data</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            padding: 30px;
        }

        table {
            width: 60%;
            margin: auto;
            border-collapse: collapse;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            background-color: #fff;
        }

        th,
        td {
            padding: 12px 20px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #e0f7fa;
        }

        h2 {
            text-align: center;
            color: #333;
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>

    <h2>Add New Test Data</h2>

    @if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('test.store') }}" method="POST">
        @csrf
        <label>Name:</label>
        <input type="text" name="name" value="{{ old('name') }}"><br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}"><br><br>

        <button type="submit">Submit</button>
    </form>

    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
        </tr>
        @foreach($user as $t)
        <tr>
            <td>{{ $t->name }}</td>
            <td>{{ $t->email }}</td>
        </tr>
        @endforeach

    </table>

    @if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

</body>

</html>