@extends('layouts.app')

@section('content')
<div class="dashboard-admin-wrapper" style="display: flex; justify-content: center; align-items: flex-start; min-height: 0; gap: 2rem; padding: 3rem 0;">
    <div class="card" style="min-width: 340px; max-width: 400px; flex: 1;">
        <div class="card-header">
            <h4>Gestion des Utilisateurs</h4>
        </div>
        <div class="card-body">
            <p>Gérer les utilisateurs (clients, livreurs, admins)</p>
            <a href="{{ route('admin.users') }}" class="btn btn-primary">Gérer les utilisateurs</a>
        </div>
    </div>
    <div class="card" style="min-width: 340px; max-width: 400px; flex: 1;">
        <div class="card-header">
            <h4>Gestion des Commandes</h4>
        </div>
        <div class="card-body">
            <p>Voir et gérer toutes les commandes, assigner les livreurs</p>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-success">Gérer les commandes</a>
        </div>
    </div>
</div>
<!-- Widgets Statistiques -->
<div class="row" style="margin-top: 0; margin-bottom: 2rem; display: flex; gap: 1.5rem; flex-wrap: wrap; justify-content: center;">
    <div class="card stat-card" style="width: 340px; max-width: 95vw; min-width: 180px; margin: 0 0.5rem;">
        <div class="card-body">
            <div class="stat-title">Utilisateurs</div>
            <div class="stat-value" style="color: #007bff;">{{ $totalUsers }}</div>
            <div class="stat-details">
                <span>Admins : <b>{{ $totalAdmins }}</b></span> |
                <span>Clients : <b>{{ $totalClients }}</b></span> |
                <span>Livreurs : <b>{{ $totalLivreurs }}</b></span>
            </div>
        </div>
    </div>
    <div class="card stat-card" style="width: 340px; max-width: 95vw; min-width: 180px; margin: 0 0.5rem;">
        <div class="card-body">
            <div class="stat-title">Commandes</div>
            <div class="stat-value" style="color: #28a745;">{{ $totalOrders }}</div>
            <div class="stat-details">
                <span>Aujourd'hui : <b>{{ $ordersToday }}</b></span> |
                <span>Cette semaine : <b>{{ $ordersThisWeek }}</b></span> |
                <span>Ce mois : <b>{{ $ordersThisMonth }}</b></span>
            </div>
        </div>
    </div>
    <div class="card stat-card" style="width: 340px; max-width: 95vw; min-width: 180px; margin: 0 0.5rem;">
        <div class="card-body">
            <div class="stat-title">Par statut</div>
            <div class="stat-details" style="margin-bottom: 0.5rem;">
                <span style="color:#ffc107;">En attente : <b>{{ $ordersByStatus['en_attente'] }}</b></span><br>
                <span style="color:#007bff;">En cours : <b>{{ $ordersByStatus['en_cours'] }}</b></span><br>
                <span style="color:#17a2b8;">Livrées : <b>{{ $ordersByStatus['livre'] }}</b></span><br>
                <span style="color:#dc3545;">Annulées : <b>{{ $ordersByStatus['annule'] }}</b></span>
            </div>
        </div>
    </div>
    <div class="card stat-card" style="width: 340px; max-width: 95vw; min-width: 180px; margin: 0 0.5rem;">
        <div class="card-body">
            <div class="stat-title">Livreurs actifs</div>
            <div class="stat-value" style="color: #6f42c1; text-align: center;">{{ $activeLivreurs }}</div>
        </div>
    </div>
</div>

<div class="row" style="display: flex; flex-wrap: wrap; gap: 2rem; justify-content: center;">
    <div class="card" style="min-width: 350px; max-width: 400px; margin: 0 auto;">
        <div class="card-header">Répartition des commandes par statut</div>
        <div class="card-body">
            <canvas id="ordersDonutChart"></canvas>
        </div>
    </div>
</div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Donut Chart
    const donutCtx = document.getElementById('ordersDonutChart').getContext('2d');
    new Chart(donutCtx, {
        type: 'doughnut',
        data: {
            labels: @json($donutLabels),
            datasets: [{
                data: @json($donutData),
                backgroundColor: [
                    'rgba(255, 205, 86, 0.8)', // En attente
                    'rgba(54, 162, 235, 0.8)', // En cours
                    'rgba(75, 192, 192, 0.8)', // Livrées
                    'rgba(255, 99, 132, 0.8)' // Annulées
                ],
                borderWidth: 1
            }]
        },
        options: {
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endsection