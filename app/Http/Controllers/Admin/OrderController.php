<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['client', 'livreur'])->orderBy('created_at', 'desc')->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['client', 'livreur']);
        $livreurs = User::where('role', 'livreur')->get();
        return view('admin.orders.show', compact('order', 'livreurs'));
    }

    public function assignLivreur(Request $request, Order $order)
    {
        $request->validate([
            'livreur_id' => 'required|exists:users,id'
        ]);

        $livreur = User::find($request->livreur_id);

        if ($livreur->role !== 'livreur') {
            return back()->with('error', 'L\'utilisateur sélectionné n\'est pas un livreur.');
        }

        $order->update([
            'livreur_id' => $request->livreur_id,
            'status' => 'en_cours'
        ]);

        return back()->with('success', 'Livreur assigné avec succès !');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:en_attente,en_cours,livre,annule'
        ]);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Statut de la commande mis à jour !');
    }
}
