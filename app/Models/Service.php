<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $primaryKey = 'idservice';
    
    protected $fillable = [
        'intitule',
        'localisation',
        'chef_service',
        'type_service',
    ];

    /**
     * Relation avec les courriers
     */
    public function courriers()
    {
        return $this->hasMany(Courrier::class, 'idservice', 'idservice');
    }

    /**
     * Compte les courriers associés
     */
    public function courriersCount()
    {
        return $this->courriers()->count();
    }
}
