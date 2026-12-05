<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Review;

class DashboardController extends Controller
{
    public function __construct()
    {
        if (!session()->has('user_id')) abort(403);
    }

    public function index()
    {
        $orders = Order::with('venue')
            ->where('user_id', session('user_id'))
            ->orderByDesc('created_at')->get();
        return view('dashboard', compact('orders'));
    }

    public function addReview(Request $request, $orderId)
    {
        $request->validate([
            'text' => 'required|min:5',
            'rating' => 'required|integer|min:1|max:5'
        ]);
        Review::create([
            'user_id'  => session('user_id'),
            'order_id' => $orderId,
            'text'     => $request->text,
            'rating'   => $request->rating,
        ]);
        return back()->with('success', 'Отзыв добавлен');
    }
}
