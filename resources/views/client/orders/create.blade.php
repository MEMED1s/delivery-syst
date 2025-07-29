@extends('layouts.app')

@section('content')
<div class="order-create-wrapper" style="padding: 2rem 0; max-width: 500px; margin: 0 auto;">
    <h1>Créer une commande</h1>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <form action="{{ route('client.orders.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <input type="text" class="form-control" id="description" name="description" value="{{ old('description') }}" required placeholder="Entrer une description de votre colis.">
        </div>
        <div class="mb-3">
            <label for="address" class="form-label">Adresse de livraison</label>
            <input type="text" class="form-control" id="address" name="address" value="{{ old('address') }}" required>
        </div>
        <div class="mb-3">
            <label for="tracking_code" class="form-label">Code de suivi</label>
            <input type="text" class="form-control" id="tracking_code" name="tracking_code" value="{{ old('tracking_code', strtoupper(uniqid('TRK'))) }}" readonly>
        </div>
        <div class="mb-3">
            <label for="details" class="form-label">Détails</label>
            <textarea class="form-control" id="details" name="details" rows="3" required placeholder="Entrez les informations sur le colis : taille, longueur, largeur, poids, hauteur, contenu etc.">{{ old('details') }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Créer la commande</button>
        <a href="{{ route('client.dashboard') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection