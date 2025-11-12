<form action="{{ route('order-details.store') }}" method="POST">
    @csrf
    <input type="number" name="order_id" placeholder="Order ID" required>
    <input type="text" name="product_name" placeholder="Product Name" required>
    <input type="number" name="quantity" placeholder="Quantity" required>
    <input type="number" step="0.01" name="price" placeholder="Price" required>
    <button type="submit">Add Order Detail</button>
</form>
