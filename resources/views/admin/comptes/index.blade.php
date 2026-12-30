@extends('layouts.admin')

@section('title', 'Gestion des comptes')

@push('header-actions')
    <a href="{{ route('admin.comptes.create') }}" class="btn btn-sm btn-danger">
        <i class="bi bi-person-plus me-1" aria-hidden="true"></i>
        Nouveau compte
    </a>
@endpush

@section('content')
    <div class="card border">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Comptes employés ({{ $comptes->count() }})</span>
            <a href="{{ route('admin.comptes.create') }}" class="btn btn-sm btn-outline-light">
                Ajouter
            </a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nom &amp; prénom</th>
                        <th>E-mail</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($comptes as $compte)
                        @php
                            $roleValue = $compte->role instanceof \BackedEnum ? $compte->role->value : (string) $compte->role;
                        @endphp
                        <tr>
                            <td>{{ $compte->nom }} {{ $compte->prenom }}</td>
                            <td>{{ $compte->email }}</td>
                            <td><span class="badge text-bg-secondary">{{ $roleValue }}</span></td>
                            <td>
                                @if ($compte->actif)
                                    <span class="badge text-bg-success">Actif</span>
                                @else
                                    <span class="badge text-bg-warning">Suspendu</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1 flex-wrap justify-content-end">
                                    <a href="{{ route('admin.comptes.edit', $compte) }}"
                                       class="btn btn-sm btn-outline-light">
                                        Modifier
                                    </a>

                                    @if (auth()->id() !== $compte->id)
                                        <form method="POST"
                                              action="{{ route('admin.comptes.toggle-actif', $compte) }}"
                                              class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-warning">
                                                {{ $compte->actif ? 'Suspendre' : 'Réactiver' }}
                                            </button>
                                        </form>

                                        <form method="POST"
                                              action="{{ route('admin.comptes.destroy', $compte) }}"
                                              class="d-inline"
                                              onsubmit="return confirm('Supprimer définitivement ce compte ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Supprimer
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">Aucun compte employé trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection