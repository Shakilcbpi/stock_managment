<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="{{route('product.store')}}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Product Name</label>
            <input type="text" name="name" required>
        </div>
        <div class="mb-3">
            <label>Purchase Price</label>
            <input type="number" name="purchase_price" required>
        </div>
        <div class="mb-3">
            <label>Sale Price</label>
            <input type="number" name="sale_price" required>
        </div>
        <div class="mb-3">
            <label>Stock Quantity</label>
            <input type="number" name="stock_qty" required>
        </div> 
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
        <div class="mb-3">
             <button type="submit">Submit</button>
        </div>
    </form>
</body>

</html>