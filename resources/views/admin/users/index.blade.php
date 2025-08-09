@extends('layouts.app')

@section('content')
<div class="users-index-wrapper" style="padding: 2rem 0; max-width: 1000px; margin: 0 auto;">
    <h1>Liste des utilisateurs</h1>
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <div class="mb-4">
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary mb-3" style="margin-top: 17px;">Ajouter un utilisateur</a>
        
        <div class="dropdown d-inline-block ms-2">
            <button class="btn btn-primary dropdown-toggle" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="width: 100px;">
                Export
            </button>
            <ul class="dropdown-menu" aria-labelledby="exportDropdown">
                <li><a class="dropdown-item" href="{{ route('admin.users.export') }}">
                    <i class="fas fa-file-excel me-2"></i>Excel
                </a></li>
                <li><a class="dropdown-item" href="{{ route('admin.users.exportTxt') }}">
                    <i class="fas fa-file-alt me-2"></i>Texte
                </a></li>
            </ul>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary" style="margin-left: 550px">Retour au Dashboard</a>
    </div>
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role }}</td>
                <td>
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-warning">Éditer</a>
                    <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection