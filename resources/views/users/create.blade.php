@extends('dashboard.main')

@section('content')
<section class="content py-5">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <!-- Carte animée -->
                <div class="card shadow-lg border-0 rounded-4 animate__animated animate__fadeInUp animate__faster">
                    
                    <!-- Header -->
                    <div class="card-header bg-gradient-primary text-white text-center rounded-top">
                        <h3 class="mb-0 fw-bold">
                            <i class="fas fa-user-plus me-2"></i> Créer un utilisateur
                        </h3>
                    </div>

                    <!-- Erreurs globales -->
                    @if ($errors->any())
                        <div class="alert alert-danger m-3 animate__animated animate__shakeX">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>⚠️ {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Formulaire -->
                    <form method="POST" action="{{ route('users.store') }}" class="p-3">
                        @csrf
                        <div class="card-body">

                            <!-- Nom -->
                            <div class="mb-4">
                                <label for="name" class="form-label fw-semibold">Nom</label>
                                <input name="name" type="text" 
                                       class="form-control form-control-lg input-animated @error('name') is-invalid @enderror" 
                                       id="name" placeholder="Entrer le nom" 
                                       value="{{ old('name') }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-4">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input name="email" type="email" 
                                       class="form-control form-control-lg input-animated @error('email') is-invalid @enderror" 
                                       id="email" placeholder="Entrer l'email" 
                                       value="{{ old('email') }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Numéro -->
                            <div class="mb-4">
                                <label for="numero" class="form-label fw-semibold">Numéro de téléphone</label>
                                <input name="numero" type="text" 
                                       class="form-control form-control-lg input-animated @error('numero') is-invalid @enderror" 
                                       id="numero" placeholder="Entrer le numéro" 
                                       value="{{ old('numero') }}">
                                @error('numero')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Mot de passe -->
                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">Mot de passe</label>
                                <input type="password" name="password" 
                                       class="form-control form-control-lg input-animated @error('password') is-invalid @enderror" 
                                       id="password" placeholder="••••••••">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Rôle -->
                            <div class="mb-4">
                                <label for="role_id" class="form-label fw-semibold">Rôle</label>
                                <select name="role_id" id="role_id" 
                                        class="form-select form-select-lg input-animated @error('role_id') is-invalid @enderror">
                                    <option value="" disabled selected>-- Sélectionner un rôle --</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}" 
                                            {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('role_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <!-- Bouton animé -->
                        <div class="card-footer text-center bg-light">
                            <button type="submit" 
                                    class="btn btn-primary btn-lg w-100 fw-bold shadow-sm btn-animated">
                                <i class="fas fa-save me-2"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Animations CSS -->
<style>
    /* Inputs animés */
    .input-animated {
        transition: all 0.3s ease-in-out;
        border-radius: 0.5rem;
    }
    .input-animated:focus {
        transform: translateY(-3px);
        box-shadow: 0 0 10px rgba(0,123,255,0.5);
    }

    /* Bouton animé */
    .btn-animated {
        transition: all 0.3s ease-in-out;
        border-radius: 50px;
    }
    .btn-animated:hover {
        transform: scale(1.05);
        box-shadow: 0 5px 20px rgba(0,123,255,0.4);
    }

    /* Header dégradé */
    .bg-gradient-primary {
        background: linear-gradient(135deg, #0062E6, #33AEFF);
    }
</style>

<!-- Animate.css (si pas encore inclus dans ton projet) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection
