<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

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

    /**
     * Exporter les commandes du client connecté au format Excel
     */
    public function exportOrdersExcel()
    {
        $orders = \App\Models\Order::where('client_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();

        // Créer le contenu CSV
        $csv = "Code de suivi,Description,Adresse,Détails,Statut,Date\n";
        
        foreach ($orders as $order) {
            $csv .= '"' . $order->tracking_code . '",';
            $csv .= '"' . str_replace('"', '""', $order->description) . '",';
            $csv .= '"' . str_replace('"', '""', $order->address) . '",';
            $csv .= '"' . str_replace('"', '""', $order->details) . '",';
            $csv .= '"' . $order->status . '",';
            $csv .= '"' . $order->created_at->format('d/m/Y H:i') . '"';
            $csv .= "\n";
        }

        $fileName = 'mes_commandes_' . now()->format('Ymd_His') . '.csv';

        return response($csv)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
    }

    /**
     * Exporter les commandes du client connecté au format texte
     */
    public function exportOrdersTxt()
    {
        $orders = \App\Models\Order::where('client_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();

        $lines = [];
        $lines[] = str_pad('Code Suivi', 20) .
                   str_pad('Description', 30) .
                   str_pad('Statut', 15) .
                   str_pad('Date', 20);
        $lines[] = str_repeat('=', 85); // ligne de séparation

        foreach ($orders as $order) {
            $lines[] =
                str_pad($order->tracking_code, 20) .
                str_pad(Str::limit($order->description, 28), 30) .
                str_pad($order->status, 15) .
                str_pad($order->created_at->format('d/m/Y H:i'), 20);
        }

        $content = implode("\n", $lines);
        $fileName = 'mes_commandes_' . now()->format('Ymd_His') . '.txt';

        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
    }
}
