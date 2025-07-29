<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Statistiques utilisateurs
        $totalAdmins = \App\Models\User::where('role', 'admin')->count();
        $totalClients = \App\Models\User::where('role', 'client')->count();
        $totalLivreurs = \App\Models\User::where('role', 'livreur')->count();
        $totalUsers = $totalAdmins + $totalClients + $totalLivreurs;

        // Statistiques commandes
        $totalOrders = \App\Models\Order::count();
        $ordersToday = \App\Models\Order::whereDate('created_at', today())->count();
        $ordersThisWeek = \App\Models\Order::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $ordersThisMonth = \App\Models\Order::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();

        // Statut des commandes
        $ordersByStatus = [
            'en_attente' => \App\Models\Order::where('status', 'en_attente')->count(),
            'en_cours' => \App\Models\Order::where('status', 'en_cours')->count(),
            'livre' => \App\Models\Order::where('status', 'livre')->count(),
            'annule' => \App\Models\Order::where('status', 'annule')->count(),
        ];

        // Livreurs actifs (ayant au moins une commande en cours ou livrée)
        $activeLivreurs = \App\Models\User::where('role', 'livreur')
            ->whereHas('livreurOrders', function ($q) {
                $q->whereIn('status', ['en_cours', 'livre']);
            })->count();

        // Données pour le graphique en barres (commandes par jour sur 7 jours)
        $ordersLast7Days = \App\Models\Order::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        $barLabels = $ordersLast7Days->pluck('date')->map(fn($d) => date('d/m', strtotime($d)))->toArray();
        $barData = $ordersLast7Days->pluck('count')->toArray();

        // Données pour le graphique donut (commandes par statut)
        $donutLabels = ['En attente', 'En cours', 'Livrées', 'Annulées'];
        $donutData = [
            $ordersByStatus['en_attente'] ?? 0,
            $ordersByStatus['en_cours'] ?? 0,
            $ordersByStatus['livre'] ?? 0,
            $ordersByStatus['annule'] ?? 0,
        ];

        return view('admin.dashboard', compact(
            'totalAdmins',
            'totalClients',
            'totalLivreurs',
            'totalUsers',
            'totalOrders',
            'ordersToday',
            'ordersThisWeek',
            'ordersThisMonth',
            'ordersByStatus',
            'activeLivreurs',
            'barLabels',
            'barData',
            'donutLabels',
            'donutData'
        ));
    }

    public function listUsers()
    {
        $users = \App\Models\User::all();
        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:admin,client,livreur',
        ]);
        $validated['password'] = bcrypt($validated['password']);
        \App\Models\User::create($validated);
        return redirect()->route('admin.users')->with('success', 'Utilisateur créé !');
    }

    public function editUser(\App\Models\User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(\Illuminate\Http\Request $request, \App\Models\User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,client,livreur',
        ]);
        $user->update($validated);
        return redirect()->route('admin.users')->with('success', 'Utilisateur modifié !');
    }

    public function deleteUser(\App\Models\User $user)
    {
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'Utilisateur supprimé !');
    }
}
