@extends('dashboard.main')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-cart-check"></i> Liste des ventes</h5>
        <a href="{{ route('charges.create') }}" class="btn btn-dark btn-sm">
            <i class="bi bi-plus-circle"></i> Nouvelle charge
        </a>
    </div>

    <div class="container-xl px-4 mt-3">
        {{-- ✅ Message de succès --}}
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        {{-- ⚠️ Message d’erreur général (si tu veux l’ajouter plus tard) --}}
        @if (session()->has('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif
    </div>

    <div class="card-body p-0">
        @if($charges->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 mb-3"></i>
                <p class="mb-0">Aucune charge enregistrée pour le moment.</p>
            </div>
        @else
            <div class="table-responsive" style="max-height: 400px;">
                <table class="table table-hover align-middle text-nowrap mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Titre</th>
                            <th>Montant (F CFA)</th>
                            <th>Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($charges as $charge)
                            <tr>
                                <td>{{ $charge->titre }}</td>
                                <td>{{ number_format($charge->montant, 0, ',', ' ') }}</td>
                                <td>{{ \Carbon\Carbon::parse($charge->date)->format('d/m/Y') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('charges.add', $charge->id) }}" 
                                       class="btn btn-outline-warning btn-sm" title="Modifier">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="{{ route('charges.showChargeDetail', $charge->id) }}" 
                                       class="btn btn-outline-info btn-sm" title="Détails">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
