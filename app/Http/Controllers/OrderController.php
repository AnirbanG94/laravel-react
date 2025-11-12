<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Orders;
use App\Models\OrderDetail;

class OrderController extends Controller
{
    public function create()
    {
        $orders = Orders::all();
        $order = Orders::getTotalAmountPerDay();
        // dd($test);
        return view('order.create', compact('orders', 'order'));
    }

    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'order_date'  => 'required',
            'order_amount' => 'required',
        ]);

        // Save data
        Orders::create([
            'order_date'  => $request->order_date,
            'order_amount' => $request->order_amount,
        ]);

        // Redirect with success message
        return redirect()->back()->with('success', 'Orders added successfully!');
    }

    public function viewdetail()
    {
        return view('order.details');
    }
    public function storeDetail(Request $request)
    {
        // Validate input
        $request->validate([
            'order_id' => 'required|integer',
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0'
        ]);

        // Call model method
        OrderDetail::insertViaProcedure(
            $request->order_id,
            $request->product_name,
            $request->quantity,
            $request->price
        );

        return response()->json(['message' => 'Order detail inserted successfully']);
    }
}
