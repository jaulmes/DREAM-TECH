@extends('dashboard.main')

@section('content')
<div class="card shadow-lg border-0 rounded-3 animate__animated animate__fadeIn">
    <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
        <h3 class="card-title mb-0">
            <i class="fas fa-users me-2"></i> Liste des utilisateurs
        </h3>
        <a href="{{ route('users.create') }}">
            <button type="button" class="btn btn-light fw-bold shadow-sm">
                <i class="fas fa-user-plus me-1"></i> Ajouter
            </button>
        </a>
    </div>

    <div class="container-xl px-4 mt-3">
        @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('message') }}
            <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
    </div>

    <!-- Table responsive -->
    <div class="card-body table-responsive">
        <table id="usersTable" class="table table-hover align-middle text-center">
            <thead class="table-primary">
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th style="width: 25%">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr class="animate__animated animate__fadeInUp">
                    <td class="fw-bold">{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('users.edit.admin', $user->id) }}" class="btn btn-sm btn-info text-white shadow-sm">
                                <i class="fas fa-edit"></i> Modifier
                            </a>
                            <form action="{{ route('users.delete', $user->id) }}" method="post" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-sm btn-danger shadow-sm">
                                    <i class="fas fa-trash-alt"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('javascript')
<!-- DataTables + Animation -->
<script>
    $(document).ready(function() {
        $('#usersTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json"
            },
            "pageLength": 5,
            "order": [[0, "asc"]],
            "responsive": true
        });
    });
</script>
@endsection
