<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class AdminController extends Controller
{
    public function __construct()
    {
        if (session('user_login') !== 'Admin26') abort(403);
    }

    public function index()
    {
        $orders = Order::with(['user','venue'])->orderByDesc('created_at')->get();
        return view('admin', compact('orders'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Новая,Мероприятие назначено,Мероприятие завершено']);
        Order::findOrFail($id)->update(['status' => $request->status]);
        return back()->with('success','Статус обновлён');
    }
}
