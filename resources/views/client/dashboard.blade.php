@extends('layouts.app')

@section('content')
<div class="client-dashboard-wrapper" style="padding: 2rem 0; max-width: 1000px; margin: 0 auto;">
    <h1>Mes commandes</h1>
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <a href="{{ route('client.orders.create') }}" class="btn btn-primary mb-3">Nouvelle commande</a>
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