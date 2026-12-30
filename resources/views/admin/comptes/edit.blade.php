@extends('layouts.admin')

@section('title', 'Modifier un compte')

@section('content')
    @php
        $currentRole = $compte->role instanceof \BackedEnum ? $compte->role->value : (string) $compte->role;
    @endphp

    <div class="card border" style="max-width: 720px;">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Modifier : {{ $compte->nom }} {{ $compte->prenom }}</span>
            <a href="{{ route('admin.comptes.index') }}" class="btn btn-sm btn-outline-light">Retour</a>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.comptes.update', $compte) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" id="nom" name="nom" value="{{ old('nom', $compte->nom) }}" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label for="prenom" class="form-label">Prénom</label>
                        <input type="text" id="prenom" name="prenom" value="{{ old('prenom', $compte->prenom) }}" class="form-control" required>
                    </div>

                    <div class="col-12">
                        <label for="email" class="form-label">Adresse e-mail</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $compte->email) }}" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label for="role" class="form-label">Rôle</label>
                        <select id="role" name="role" class="form-select" required>
                            @foreach ($roles as $roleCase)
                                <option value="{{ $roleCase->value }}" @selected(old('role', $currentRole) === $roleCase->value)>
                                    {{ ucfirst($roleCase->value) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input type="checkbox" id="actif" name="actif" value="1" class="form-check-input"
                                   @checked(old('actif', $compte->actif))>
                            <label for="actif" class="form-check-label">Compte actif</label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label">Nouveau mot de passe (optionnel)</label>
                        <input type="password" id="password" name="password" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-danger">Mettre à jour</button>
                    <a href="{{ route('admin.comptes.index') }}" class="btn btn-outline-light">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection