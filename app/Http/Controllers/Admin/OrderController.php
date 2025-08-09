<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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

    /**
     * Exporter toutes les commandes au format Excel
     */
    public function exportOrdersExcel()
    {
        $orders = Order::with(['client', 'livreur'])->orderBy('created_at', 'desc')->get();

        // Créer le contenu CSV
        $csv = "Code de suivi,Client,Livreur,Description,Adresse,Statut,Date de création\n";
        
        foreach ($orders as $order) {
            $csv .= '"' . $order->tracking_code . '",';
            $csv .= '"' . str_replace('"', '""', $order->client ? $order->client->name : 'N/A') . '",';
            $csv .= '"' . str_replace('"', '""', $order->livreur ? $order->livreur->name : 'Non assigné') . '",';
            $csv .= '"' . str_replace('"', '""', $order->description) . '",';
            $csv .= '"' . str_replace('"', '""', $order->address) . '",';
            $csv .= '"' . $order->status . '",';
            $csv .= '"' . $order->created_at->format('d/m/Y H:i') . '"';
            $csv .= "\n";
        }

        $fileName = 'toutes_commandes_' . now()->format('Ymd_His') . '.csv';

        return response($csv)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
    }

    /**
     * Exporter toutes les commandes au format texte
     */
    public function exportOrdersTxt()
    {
        $orders = Order::with(['client', 'livreur'])->orderBy('created_at', 'desc')->get();

        $lines = [];
        $lines[] = str_pad('Code Suivi', 15) .
                   str_pad('Client', 20) .
                   str_pad('Livreur', 20) .
                   str_pad('Statut', 12) .
                   str_pad('Date', 20);
        $lines[] = str_repeat('=', 87); // ligne de séparation

        foreach ($orders as $order) {
            $lines[] =
                str_pad($order->tracking_code, 15) .
                str_pad(Str::limit($order->client ? $order->client->name : 'N/A', 18), 20) .
                str_pad(Str::limit($order->livreur ? $order->livreur->name : 'Non assigné', 18), 20) .
                str_pad($order->status, 12) .
                str_pad($order->created_at->format('d/m/Y H:i'), 20);
        }

        $content = implode("\n", $lines);
        $fileName = 'toutes_commandes_' . now()->format('Ymd_His') . '.txt';

        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
    }
}
