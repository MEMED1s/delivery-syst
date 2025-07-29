@extends('layouts.app')

@section('content')
<div class="livreur-order-show-wrapper" style="padding: 2rem 0; max-width: 900px; margin: 0 auto;">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Détails de la Commande</h4>
            <a href="{{ route('livreur.dashboard') }}" class="btn btn-secondary">Retour au Dashboard</a>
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

            <div class="d-flex flex-wrap gap-4">
                <div style="min-width: 300px; flex: 1;">
                    <h5>Informations de la commande</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Code de suivi:</strong></td>
                            <td>{{ $order->tracking_code }}</td>
                        </tr>
                        <tr>
                            <td><strong>Client:</strong></td>
                            <td>{{ $order->client->name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Email client:</strong></td>
                            <td>{{ $order->client->email }}</td>
                        </tr>
                        <tr>
                            <td><strong>Description:</strong></td>
                            <td>{{ $order->description }}</td>
                        </tr>
                        <tr>
                            <td><strong>Adresse de livraison:</strong></td>
                            <td>{{ $order->address }}</td>
                        </tr>
                        <tr>
                            <td><strong>Détails:</strong></td>
                            <td>{{ $order->details ?? 'Aucun détail' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Date de création:</strong></td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
                <div style="min-width: 300px; flex: 1;">
                    <h5>Statut et Actions</h5>
                    <div class="mb-3">
                        <label><strong>Statut actuel:</strong></label>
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
                    </div>
                    @if($order->status !== 'livre' && $order->status !== 'annule')
                    <form action="{{ route('livreur.orders.update-status', $order) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="status" class="form-label">Changer le statut:</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="en_cours" {{ $order->status == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                <option value="livre" {{ $order->status == 'livre' ? 'selected' : '' }}>Livré</option>
                                <option value="annule" {{ $order->status == 'annule' ? 'selected' : '' }}>Annulé</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-warning">Mettre à jour le statut</button>
                    </form>
                    @else
                    <div class="alert alert-info">
                        Cette commande est {{ $order->status === 'livre' ? 'livrée' : 'annulée' }}. Aucune modification possible.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection