@extends('layouts.app')

@section('content')
<div class="orders-index-wrapper" style="padding: 2rem 0; max-width: 1200px; margin: 0 auto;">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Gestion des Commandes</h4>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Retour au Dashboard</a>
        </div>
        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
            @endif

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Code de Suivi</th>
                            <th>Client</th>
                            <th>Livreur</th>
                            <th>Description</th>
                            <th>Adresse</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->tracking_code }}</td>
                            <td>{{ $order->client->name }}</td>
                            <td>
                                @if($order->livreur)
                                {{ $order->livreur->name }}
                                @else
                                <span class="text-muted">Non assigné</span>
                                @endif
                            </td>
                            <td>{{ Str::limit($order->description, 50) }}</td>
                            <td>{{ Str::limit($order->address, 50) }}</td>
                            <td>
                                @switch($order->status)
                                @case('en_attente')
                                <span class="badge bg-warning">En attente</span>
                                @break
                                @case('en_cours')
                                <span class="badge bg-info">En cours</span>
                                @break
                                @case('livre')
                                <span class="badge bg-success">Livré</span>
                                @break
                                @case('annule')
                                <span class="badge bg-danger">Annulé</span>
                                @break
                                @endswitch
                            </td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary">Voir</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Aucune commande trouvée</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection