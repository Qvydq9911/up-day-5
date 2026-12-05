<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Order, Venue};
class OrderController extends Controller
{
    public function __construct()
    {
        if(!session('user_id')) abort(403);
    }

    public function create()
    {
        $venues = Venue::all();
        return view('order_create', compact('venues'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'venue_id'        => 'required|exists:venues,id',
            'start_date'      => 'required|date|after:now',
            'payment_method'  => 'required|in:Наличные,Банковская карта,Расчётный счёт',
        ]);

        Order::create([
            'user_id'        => session('user_id'),
            'venue_id'       => $request->venue_id,
            'start_date'     => $request->start_date,
            'payment_method' => $request->payment_method,
            'status'         => 'Новая',
        ]);

        return redirect('/dashboard')->with('success','Заявка отправлена на согласование');
    }
}
