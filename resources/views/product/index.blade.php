<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Product page</h2>

    <table class="table">
        <thead>
            <tr>
                <th scope="2">Edit</th>
                 <th scope="2">Name</th>
                <th scope="2">Purchase Price</th>
                <th scope="2">Sale Price</th>
                <th scope="2">SKU</th>
                <th scope="2">Stock</th>
                <th scope="2">Status</th>
                <th scope="2">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <th scope="2"><a href="#"><button>edit</button></a></th>
                <th scope="2">{{$product->name}}</th>
                <td colspan="2">{{$product->purchase_price}}</td>
                <td colspan="2">{{$product->sale_price}}</td>
                <td colspan="2">{{$product->sku}}</td>
                <td colspan="2">{{$product->stock_qty}}</td>
                <td colspan="2">{{$product->status}}</td>
                 <th scope="2"><a href="#"><button>delete</button></a></th>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>