<?php

namespace App\Livewire;

use App\Models\Charge;
use App\Models\Client;
use App\Models\Compte;
use App\Models\facture;
use App\Models\Produit;
use App\Models\Transaction;
use App\Models\Vente;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class FormulaireVenteProduit extends Component
{
    public $cartContent;
    public $montantTotal;
    public $client_id, $nom, $numero, $montantVerse, $reduction,
            $commission, $agentOperant, $modePaiement;

    protected $listeners = ['ProduitAjoute' => 'updateCart',
                            'quantiteModifier' =>'updateCart'];

    public function montantTotal(){
        $this->cartContent = Session::get('cart', []);
        $montantTotal = 0;
        foreach($this->cartContent as $item){
            $montantTotal += $item['quantity'] * (int)$item['price'];
        }
        return $montantTotal;
    }

    public function validerVente(){
         $this->validate([
            'client_id' => 'required_without:nom,numero',
            'montantVerse' => 'required|numeric|min:0',
            'modePaiement' => 'required|numeric',
            'agentOperant' => 'string',
            'commission' => 'nullable|numeric|min:0',
            'reduction' => 'nullable|numeric|min:0',
        ],[
            'client_id.required_without' => "choisir un client existant ou cliquez sur nouveau client pour saisir les informations d'un nouveau client",
            'montantVerse.required' => "Le montant verse est obligatoire",
            'montantVerse.numeric' => "Le montant verse doit etre un nombre",
            'montantVerse.min' => "Le montant verse ne peut pas etre inferieur a 0",
            'modePaiement.required' => "Le mode de paiement est obligatoire",
            'modePaiement.numeric' => "Le mode de paiement doit etre un nombre",
            'agentOperant.string' => "Le nom de l'agent operant doit etre une chaine de caractere",
            'commission.numeric' => "La commission doit etre un nombre",
            'commission.min' => "La commission ne peut pas etre inferieur a 0",
            'reduction.numeric' => "La reduction doit etre un nombre",
            'reduction.min' => "La reduction ne peut pas etre inferieur a 0",
        ]);
        DB::beginTransaction();
        try{

            //j'enregistre le client lies a la vente
            if(!$this->client_id){
                $clients = new Client();
                $clients->nom = $this->nom;
                $clients->numero = $this->numero;
                $clients->save();
            }elseif($this->client_id){
                $clients = Client::find($this->client_id);
            }else{
                session()->flash('error', "Vous devez choisir un client existant OU saisir les informations d'un nouveau client.");
                return;
            }

            $comptes = Compte::find( $this->modePaiement);

            if(!$comptes){
                return redirect()->back()->with('error', "vous devez
                choisir le compte pour l'enregistrrement de la vente");
            }
            
            $dateHeure = now();

            $moi = now()->month;
            $annee = $dateHeure->format('y');
            $jour = $dateHeure->format('d');

            //enregistrement transaction
            $transactions = new Transaction();
            
            $transactions->date = $dateHeure->format('Y-m-d');
            $transactions->moi = $moi;
            $transactions->heure = $dateHeure->format('H:i:s');
            // if(!$request->client_id){
            //     $transactions->client_id = $clients->id;
            // }else{
            //     $transactions->client_id = $request->client_id;
            // }
            $transactions->type = 'Vente';
            $transactions->compte_id = $comptes->id;
            $transactions->montantVerse = $this->montantVerse;
            $transactions->user_id = Auth::user()->id;


            //recuperer le panier
            $panier = Session::get('cart', []);
            
            $article= [];
            $prixAchat = 0;

            //quantite total
            $qteTotalProduit = 0;
            
            //montant total du panier sans la reduction
            $montantTotal = 0;
            foreach($panier as $row) {
                $sommePrixAchat = $row['prix_achat'] * $row['quantity'];
                $sommePrixCatalogue = $row['price'] * $row['quantity'];

                $qteTotalProduit = $qteTotalProduit + 1;

                $montantTotal = $montantTotal + $sommePrixCatalogue;
                $prixAchat = $prixAchat + $sommePrixAchat;

            }
            $transactions->prixAchat = $prixAchat;
            
            //creation d'une vente
            $ventes = new Vente();
            $ventes->dateEncour = now()->format('m-Y');
            if(!$this->client_id){
                $ventes->client_id = $clients->id;
            }else{
                $ventes->client_id = $this->client_id;
            }
            $ventes->reduction = $this->reduction;
            $ventes->agentOperant = $this->agentOperant;
            $ventes->commission = $this->commission;
            $ventes->montantTotal = $montantTotal;
            $ventes->NetAPayer = $montantTotal - $ventes->reduction;
            $ventes->montantVerse = $this->montantVerse;
            $ventes->compte_id = $comptes->id;
            $ventes->qteTotal = $qteTotalProduit;
            $ventes->date = date('d-m-Y');
            $ventes->user_id = Auth::user()->id;
            if($ventes->NetAPayer > $transactions->montantVerse){
                $ventes->statut = "non termine";
                $ventes->dateLimitePaiement = '';
            }
            else{
                $ventes->statut = "termine";
            }
            
            //compter le nombre de vente pour incrementer le numero de la facture
            $numero =Vente::where('date', $ventes->date )->get()->count() + 1;
            $name = Auth::user()->name;
            $numeroFacture = substr($name, 0, 3).'_'.$annee.'_'.$moi.'_'.$jour.'_'.$numero;
            
            //dd($panier);
            $totalPrixAchat = 0;
            //stocker le total des prix d'achat des produits de la facture
            foreach($panier as $produit){
                $articles = Produit::find($produit['id']);
                $prixAchat = $articles->prix_achat;
                $totalPrixAchat = $totalPrixAchat + $prixAchat;
            }
            $ventes->totalAchat = $totalPrixAchat;

            $ventes->save();
            if($montantTotal > 50000){
                $charges = new Charge();
                $charges->titre = "commission pour la vente de ". $ventes->nomClient. " a ". $ventes->agentOperant; 
                $charges->montant = $ventes->commission;
                $charges->date = $dateHeure->format('Y/m/d');
                $comptes->montant = $comptes->montant - $ventes->commission;

                $comptes->save();
                $charges->save();
            }

            //je fais une mise a jour du montant dans les comptes
            $comptes->montant = $comptes->montant + $transactions->montantVerse - $ventes->commission;

            $comptes->save();
            $transactions->vente_id = $ventes->id;
            $transactions->save();

            //je relie chaque produit du panier a la vente 
            foreach($panier as $produit){
                $ventes->produits()->attach($produit['id'], [
                    'quantity' => $produit['quantity'],
                    'price' => $produit['price']

                ]);
            }

            //je relis chaque produit a la transaction
            foreach ($panier as $item) {
                $transactions->produits()->attach($item['id'], [
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }
            
            //creer une facture pour enregistrer dans le systeme
            $factures = new facture();
            $factures->numeroFacture = $numeroFacture;
            $factures->vente_id = $ventes->id;
            $factures->save();
                    
            // mettre a jour le stock
            foreach($panier as $item){
                $articles = Produit::find($item['id']);
                $articles->stock = $articles->stock - $item['quantity'];
                $articles->save();
            }
            $reduction = $ventes->reduction;
            //net a payer
            $netAPayer = $ventes->montantTotal -  $reduction;

            // chrger les donnee sur la facture pour avoyer sur une vue qui sera converti en pdf
            $pdf = Pdf::loadView('panier.factures',
                [
                    'reduction' => $reduction,
                    'ventes' =>$ventes,
                    'clients' =>$clients,
                    'numeroFacture'=>$numeroFacture,
                    'netAPayer' => $netAPayer,
                    'panier' => $panier,
                    'factures' =>$factures,
                ]
            );
            $this->reset();
            DB::commit();
            Session::forget('cart');
            $this->dispatch('venteEnregistre');
            session()->flash('success', 'la vente a ete enregistree avec succes; la facture est affiche dans le nouvel onglet');
            return response()->streamDownload(function() use($pdf){
                echo $pdf->output();
            }, 'Vent_'.$numeroFacture.'-'.$clients->numero.'.pdf');
            //
        }catch(Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error', 'une erreur est survenue: '. $e->getMessage());
        }
    }
    
    public function render()
    {
        $comptes = Compte::all();
        $clients = Client::all();
        return view('livewire.formulaire-vente-produit', 
            [
                'comptes' => $comptes,
                'clients' => $clients
            ]
        );
    }
}
