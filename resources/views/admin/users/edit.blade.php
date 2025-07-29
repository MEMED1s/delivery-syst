@extends('layouts.app')

@section('content')
<div class="user-edit-wrapper" style="padding: 2rem 0; max-width: 500px; margin: 0 auto;">
    <h1>Éditer l'utilisateur</h1>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nom</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>
        <div class="mb-3">
            <label for="role" class="form-label">Rôle</label>
            <select class="form-control" id="role" name="role" required>
                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="client" {{ old('role', $user->role) == 'client' ? 'selected' : '' }}>Client</option>
                <option value="livreur" {{ old('role', $user->role) == 'livreur' ? 'selected' : '' }}>Livreur</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="{{ route('admin.users') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection