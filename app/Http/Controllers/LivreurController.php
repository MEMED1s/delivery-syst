<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Middleware\IsLivreur;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;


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

    /**
     * Exporter les commandes du livreur connecté au format CSV
     */
    public function exportOrdersExcel()
    {
        $user = Auth::user();
        $orders = $user->livreurOrders()->with('client')->orderBy('created_at', 'desc')->get();
    
        $csv = chr(239) . chr(187) . chr(191); // BOM UTF-8
        $csv .= "Code de suivi,Client,Description,Adresse,Statut,Date\n";
    
        foreach ($orders as $order) {
            $csv .= '"' . $order->tracking_code . '",';
            $csv .= '"' . ($order->client ? $order->client->name : '') . '",';
            $csv .= '"' . str_replace('"', '""', $order->description) . '",';
            $csv .= '"' . str_replace('"', '""', $order->address) . '",';
            $csv .= '"' . $order->status . '",';
            $csv .= '"' . $order->created_at->format('d/m/Y H:i') . '"' . "\n";
        }
    
        $fileName = 'commandes_livreur_' . now()->format('Ymd_His') . '.csv';
    
        return response($csv)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
    }


    /**
     * Exporter les commandes du livreur connecté au format texte
     */
public function exportOrdersTxt()
{
    $user = Auth::user();
    $orders = $user->livreurOrders()->with('client')->orderBy('created_at', 'desc')->get();

    $lines = [];

    $lines[] = str_pad('Code Suivi', 20) .
               str_pad('Client', 20) .
               str_pad('Statut', 15) .
               str_pad('Date', 20);
    $lines[] = str_repeat('=', 75); // ligne de séparation

    foreach ($orders as $order) {
        $lines[] =
            str_pad($order->tracking_code, 20) .
            str_pad($order->client ? $order->client->name : '', 20) .
            str_pad($order->status, 15) .
            str_pad($order->created_at->format('d/m/Y H:i'), 20);

        $lines[] = 'Description : ' . $order->description;
        $lines[] = 'Adresse     : ' . $order->address;
        $lines[] = str_repeat('-', 75);
    }

    $content = implode("\n", $lines);
    $fileName = 'commandes_livreur_' . now()->format('Ymd_His') . '.txt';

    return response($content)
        ->header('Content-Type', 'text/plain')
        ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
}

}