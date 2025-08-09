@extends('layouts.app')

@section('content')
<div class="livreur-dashboard-wrapper" style="padding: 2rem 0; max-width: 1200px; margin: 0 auto;">
    <div class="card">
        <div class="card-header">
            <h4>Dashboard Livreur</h4>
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

            <h5>Mes Commandes Assignées</h5>

            <div class="mb-4">
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="width: 100px;">
                        Export
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="exportDropdown">
                        <li><a class="dropdown-item" href="{{ route('livreur.orders.export') }}">
                            <i class="fas fa-file-excel me-2"></i>Excel
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('livreur.orders.exportTxt') }}">
                            <i class="fas fa-file-alt me-2"></i>Texte
                        </a></li>
                    </ul>
                </div>
            </div>

            @if($orders->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Code de Suivi</th>
                            <th>Client</th>
                            <th>Description</th>
                            <th>Adresse</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->tracking_code }}</td>
                            <td>{{ $order->client->name }}</td>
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
                                <a href="{{ route('livreur.orders.show', $order) }}" class="btn btn-sm btn-primary">Voir</a>
                                @if($order->status !== 'livre' && $order->status !== 'annule')
                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#updateStatusModal{{ $order->id }}">
                                    Modifier statut
                                </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Modals pour changer le statut -->
            @foreach($orders as $order)
            @if($order->status !== 'livre' && $order->status !== 'annule')
            <div class="modal fade" id="updateStatusModal{{ $order->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Modifier le statut de la commande</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('livreur.orders.update-status', $order) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="status{{ $order->id }}" class="form-label">Nouveau statut:</label>
                                    <select name="status" id="status{{ $order->id }}" class="form-select" required>
                                        <option value="en_cours" {{ $order->status == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                        <option value="livre" {{ $order->status == 'livre' ? 'selected' : '' }}>Livré</option>
                                        <option value="annule" {{ $order->status == 'annule' ? 'selected' : '' }}>Annulé</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif
            @endforeach
            @else
            <div class="alert alert-info">
                Aucune commande ne vous a été assignée pour le moment.
            </div>
            @endif
        </div>
    </div>
</div>
@endsection