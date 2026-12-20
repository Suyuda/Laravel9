<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CartService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('items')->orderByDesc('id');
        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }
        return view('account', ['orders' => $query->get()]);
    }

    public function store(Request $request, CartService $cart)
    {
        $data = $request->validate(['revision' => 'required|string|size:64']);
        $order = $cart->checkout($request->user(), $data['revision']);
        return redirect()->route('account')->with('success', "Заказ №{$order->id} оформлен.");
    }
}
