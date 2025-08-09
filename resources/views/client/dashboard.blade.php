@extends('layouts.app')

@section('content')
<div class="client-dashboard-wrapper" style="padding: 2rem 0; max-width: 1000px; margin: 0 auto;">
    <h1>Mes commandes</h1>
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <div class="mb-4">
        <a href="{{ route('client.orders.create') }}" class="btn btn-primary mb-3" style="margin-top: 17px;">Nouvelle commande</a>
        
        <div class="dropdown d-inline-block ms-2">
            <button class="btn btn-primary dropdown-toggle" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="width: 100px;">
                Export
            </button>
            <ul class="dropdown-menu" aria-labelledby="exportDropdown">
                <li><a class="dropdown-item" href="{{ route('client.orders.export') }}">
                    <i class="fas fa-file-excel me-2"></i>Excel
                </a></li>
                <li><a class="dropdown-item" href="{{ route('client.orders.exportTxt') }}">
                    <i class="fas fa-file-alt me-2"></i>Texte
                </a></li>
            </ul>
        </div>
    </div>
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tracking code</th>
                <th>Description</th>
                <th>Adresse</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td>{{ $order->tracking_code }}</td>
                <td>{{ $order->description }}</td>
                <td>{{ $order->address }}</td>
                <td>{{ $order->status }}</td>
                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Aucune commande trouvée.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection