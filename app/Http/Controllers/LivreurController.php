<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LivreurController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $orders = $user->livreurOrders()->with('client')->orderBy('created_at', 'desc')->get();
        return view('livreur.dashboard', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        // Vérifier que la commande appartient au livreur connecté
        if ($order->livreur_id !== Auth::id()) {
            return back()->with('error', 'Vous n\'êtes pas autorisé à modifier cette commande.');
        }

        $request->validate([
            'status' => 'required|in:en_cours,livre,annule'
        ]);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Statut de la commande mis à jour !');
    }

    public function showOrder(Order $order)
    {
        // Vérifier que la commande appartient au livreur connecté
        if ($order->livreur_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        $order->load('client');
        return view('livreur.orders.show', compact('order'));
    }
}
