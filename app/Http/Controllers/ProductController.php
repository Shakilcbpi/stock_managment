<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use Exception;

class ProductController extends Controller
{
    //
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('product.index', compact('products'));
    }

    public function create()
    {
        return view('product.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string",
            "purchase_price" => "required|numeric|min:0",
            "sale_price" => "required|numeric|min:0",
            "stock_qty" => "required|integer|min:0",
            "status" => "required|string|in:active,inactive"
        ]);

        $sku = substr($request->name, 0, 3) . rand(111, 999);

        $data = Product::create([
            "name" => $validated["name"],
            "purchase_price" => $validated["purchase_price"],
            "sale_price" => $validated["sale_price"],
            "stock_qty" => $validated["stock_qty"],
            "sku" => $sku,
            "status" => $validated["status"],
        ]);

        return redirect()->route('product.list'); // response()->json(['msg' => 'success', 'data' => $data]);
    }


    //First way (Pessimistic Locking) 
    //This method locks the row until the operation is completed
    public function productOrder(Request $request, int $productID, int $quantity)
    {
        $validated = $request->validate([
            'customer_name' => "required|string",
        ]);

        DB::beginTransaction();
        try {

            $product = Product::where('id', $productID)->lockForUpdate()->first();


            if (!$product || $product->stock_qty < $quantity) {
                throw new \Exception('Stock not available');
            }
            $product->decrement('stock_qty', $quantity);


            $grandTotal = $quantity * $product->sale_price;

            $order = Order::create([
                'product_id'    => $product->id,
                'customer_name' => $validated['customer_name'],
                'quantity'      => $quantity,
                'grand_total'   => $grandTotal,
            ]);

            DB::commit();
            return response()->json([
                'message' => "Product order successful",
                'data' => $order
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }


    //Here is another way.  
    //This function will not lock any rows and will not make any requests wait.
    public function placeProductOrder(Request $request, int $productID, int $quantity)
    {

        $validated = $request->validate([
            'customer_name' => "required|string",
        ]);

        DB::beginTransaction();
        try {

            $product = Product::findOrFail($productID);
            $update_qty = Product::where('id', $productID)
                ->where('stock_qty', '>=', $quantity)
                ->decrement('stock_qty', $quantity);

            if ($update_qty === 0) {
                throw new \Exception('Stock not available');
            }


            $grandTotal = $quantity * $product->sale_price;

            $order = Order::create([
                'product_id'    => $product->id,
                'customer_name' => $validated['customer_name'],
                'quantity'      => $quantity,
                'grand_total'   => $grandTotal,
            ]);

            DB::commit();
            return response()->json([
                'message' => "Product order successful",
                'data' => $order
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}
