<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class ClientController extends Controller
{
    public function dashboard()
    {
        $orders = \App\Models\Order::where('client_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();
        return view('client.dashboard', compact('orders'));
    }

    public function createOrder()
    {
        return view('client.orders.create');
    }

    public function storeOrder(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'details' => 'required|string',
        ]);
        $validated['client_id'] = Auth::user()->id;
        $validated['tracking_code'] = strtoupper(uniqid('TRK'));
        $validated['status'] = 'en_attente';

        \App\Models\Order::create($validated);
        return redirect()->route('client.dashboard')->with('success', 'Commande créée !');
    }
}
