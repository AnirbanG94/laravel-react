<!-- resources/views/products/index.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>AJAX CRUD Example in Laravel</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<h2>Product List (AJAX CRUD)</h2>

<!-- Add Product Form -->
<form id="addProductForm">
    <input type="text" name="name" placeholder="Product Name" required>
    <input type="number" step="0.01" name="price" placeholder="Price" required>
    <button type="submit">Add</button>
</form>

<hr>

<!-- Display Products -->
<div id="productList"></div>

<script>
$(document).ready(function () {
    fetchProducts();

    // Setup CSRF token for AJAX
    $.ajaxSetup({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
    });

    // Fetch all products
    function fetchProducts() {
        $.get('/fetch-products', function (res) {
            let html = '<table border="1" cellpadding="5"><tr><th>ID</th><th>Name</th><th>Price</th><th>Actions</th></tr>';
            $.each(res.products, function (key, item) {
                html += `
                    <tr data-id="${item.id}">
                        <td>${item.id}</td>
                        <td><input type="text" class="name" value="${item.name}"></td>
                        <td><input type="number" class="price" value="${item.price}"></td>
                        <td>
                            <button class="updateBtn">Update</button>
                            <button class="deleteBtn">Delete</button>
                        </td>
                    </tr>`;
            });
            html += '</table>';
            $('#productList').html(html);
        });
    }

    // Add Product
    $('#addProductForm').submit(function (e) {
        e.preventDefault();
        let formData = $(this).serialize();

        $.post('/products', formData, function (res) {
            if (res.success) {
                fetchProducts();
                $('#addProductForm')[0].reset();
            }
        });
    });

    // Update Product
    $(document).on('click', '.updateBtn', function () {
        let row = $(this).closest('tr');
        let id = row.data('id');
        let name = row.find('.name').val();
        let price = row.find('.price').val();

        $.ajax({
            url: `/products/${id}`,
            type: 'PUT',
            data: {name: name, price: price},
            success: function (res) {
                if (res.success) fetchProducts();
            }
        });
    });

    // Delete Product
    $(document).on('click', '.deleteBtn', function () {
        if (!confirm('Are you sure?')) return;
        let id = $(this).closest('tr').data('id');

        $.ajax({
            url: `/products/${id}`,
            type: 'DELETE',
            success: function (res) {
                if (res.success) fetchProducts();
            }
        });
    });
});
</script>

</body>
</html>
