<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usager extends Model
{
    protected $table      = 'usagers';
    protected $primaryKey = 'idusager';

    protected $fillable = [
        'nom','prenom','contact','type_usager','structure','service',
    ];

    const TYPES = ['Particulier','Direction_regionale','Structure','Cabinet'];

    public function courriers()
    {
        return $this->hasMany(Courrier::class, 'idusager', 'idusager');
    }

    public function nomComplet(): string
    {
        return trim($this->prenom . ' ' . $this->nom);
    }
}