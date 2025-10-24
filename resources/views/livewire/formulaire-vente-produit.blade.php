<div class="card shadow-sm border-0" >
    <div class="card-body">
        <!-- Choix du client -->
        <div class="mb-4">
            <label class="form-label fw-semibold">Client</label>
            <!--message d'erreur si ni client existant ni nouveau client n'est selectionne-->
            <div class="d-flex gap-3 align-items-end flex-wrap">
                <div class="flex-fill">
                    <select class="form-select @error('client_id') is-invalid @enderror" wire:model="client_id" id="clientSelect">
                        <option selected >Choisir un client existant...</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->nom }}</option>
                        @endforeach
                    </select>
                    @error('client_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <button type="button" class="btn btn-outline-primary btn-sm" id="toggleClient">
                    <i class="bi bi-person-plus"></i> Nouveau client
                </button>
            </div>
        </div>

        <!-- Nouveau client -->
        <div id="nouveauClientFields" class="bg-light p-3 rounded mb-4 d-none">
            <h6 class="text-primary fw-semibold mb-3">🆕 Enregistrer un nouveau client</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nom" class="form-label">Nom du client</label>
                    <input type="text" class="form-control @error('nom') is-invalid @enderror" wire:model="nom" id="nom" placeholder="Ex: Jean Dupont">
                    @error('nom')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="numero" class="form-label">Numéro de téléphone</label>
                    <input type="number" class="form-control @error('numero') is-invalid @enderror" wire:model="numero" id="numero" placeholder="Ex: 650123456">
                    @error('numero')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Montant et réduction -->
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="montantVerse" class="form-label">💰 Montant versé</label>
                <input type="number" class="form-control @error('montantVerse') is-invalid @enderror"
                       wire:model="montantVerse" id="montantVerse" placeholder="0">
                @error('montantVerse')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="reduction" class="form-label">🔻 Réduction</label>
                <input type="number" class="form-control @error('reduction') is-invalid @enderror"
                       wire:model="reduction" id="reduction" placeholder="0">
                @error('reduction')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Commission et agent -->
        @if($this->montantTotal() > 50000)
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="commission" class="form-label">Commission</label>
                    <input type="number" class="form-control @error('commission') is-invalid @enderror"
                           wire:model="commission" id="commission" placeholder="Ex: 2000">
                    @error('commission')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="agentOperant" class="form-label">Agent opérant</label>
                    <input type="text" class="form-control @error('agentOperant') is-invalid @enderror"
                           wire:model="agentOperant" id="agentOperant" placeholder="Nom de l’agent">
                    @error('agentOperant')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        @endif

        <!-- Mode de paiement -->
        <div class="mb-4">
            <label for="modePaiement" class="form-label fw-semibold">💳 Mode de paiement</label>
            <select class="form-select @error('modePaiement') is-invalid @enderror" wire:model="modePaiement" id="modePaiement">
                <option selected >Choisir un mode de paiement...</option>
                @foreach($comptes as $compte)
                    <option value="{{ $compte->id }}">{{ $compte->nom }}</option>
                @endforeach
            </select>
            @error('modePaiement')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Bouton de soumission -->
        <div class="text-end">
            <!--afficharge du message d'erreur-->
            @if (session()->has('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            <button type="button" wire:click="validerVente"
                    class="btn btn-primary px-4 d-inline-flex align-items-center justify-content-center"
                    wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="validerVente">
                    <i class="bi bi-save"></i> Enregistrer la transaction
                </span>
                <span wire:loading wire:target="validerVente">
                    <div class="spinner-border spinner-border-sm me-2 text-light" role="status"></div>
                    Enregistrement...
                </span>
            </button>
        </div>
    </div>
</div>

<!-- Script pour gérer l'affichage du formulaire client -->
<script>
    document.getElementById('toggleClient').addEventListener('click', function() {
        const newClientFields = document.getElementById('nouveauClientFields');
        const clientSelect = document.getElementById('clientSelect');

        if (newClientFields.classList.contains('d-none')) {
            newClientFields.classList.remove('d-none');
            clientSelect.disabled = true;
            this.textContent = "Sélectionner un client existant";
            this.classList.replace('btn-outline-primary', 'btn-outline-secondary');
        } else {
            newClientFields.classList.add('d-none');
            clientSelect.disabled = false;
            this.textContent = "Nouveau client";
            this.classList.replace('btn-outline-secondary', 'btn-outline-primary');
        }
    });
</script>

