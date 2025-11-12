<!DOCTYPE html>
<html>

<head>
    <title>Orders Page</title>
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

        #btn_id {
            background-color: #4CAF50;
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>

    <h2>Orders Page</h2>

    @if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf
        <label>Order Date:</label>
        <input type="date" name="order_date" value=""><br><br>

        <label>Order Amount:</label>
        <input type="text" name="order_amount" value=""><br><br>

        <button type="submit" id="btn_id">Submit</button>
    </form>

    <p>Total Order Per Day : {{ $order }}</p>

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