<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Courrier extends Model
{
    protected $table      = 'courriers';
    protected $primaryKey = 'idcourrier';

    protected $fillable = [
        'num_courrier','type_courrier','origine_courrier',
        'date_arrivee','date_depart','objet','destinataire',
        'statut','chemin_pdf','reponse_courrier',
        'idusager','idservice','idutilisateur',
    ];

    protected $casts = [
        'date_arrivee'     => 'date',
        'date_depart'      => 'date',
        'date_creation'    => 'datetime',
        'date_modification'=> 'datetime',
        'date_suppression' => 'datetime',
    ];

    const STATUTS = ['Non_traite','En_attente','En_cours','Traite','Archive'];
    const TYPES   = ['Entrant','Sortant'];
    const ORIGINES= ['Cabinet','Direction_centrale','DREN','Particulier','Structure'];

    // Relations
    public function usager()      { return $this->belongsTo(Usager::class,      'idusager',      'idusager'); }
    public function service()     { return $this->belongsTo(Service::class,     'idservice',     'idservice'); }
    public function utilisateur() { return $this->belongsTo(User::class, 'idutilisateur', 'idutilisateur'); }

    // Numéro chronologique automatique
    public static function genererNumero(): string
    {
        $annee   = now()->format('Y');
        $dernier = self::whereYear('date_creation', $annee)->count() + 1;
        return 'CR-' . $annee . '-' . str_pad($dernier, 4, '0', STR_PAD_LEFT);
    }

    // Scopes
    public function scopeEntrants($q)  { return $q->where('type_courrier','Entrant'); }
    public function scopeSortants($q)  { return $q->where('type_courrier','Sortant'); }
    public function scopeNonTraites($q){ return $q->where('statut','Non_traite'); }
    public function scopeEnAttente($q) { return $q->where('statut','En_attente'); }

    public function estEntrant(): bool { return $this->type_courrier === 'Entrant'; }
    public function estSortant(): bool { return $this->type_courrier === 'Sortant'; }
}