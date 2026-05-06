<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Entrepot extends Model
{
    protected $fillable = [
        'nom', 'code', 'adresse', 'ville', 'telephone',
        'responsable_id', 'capacite', 'zones', 'actif'
    ];

    protected $casts = [
        'zones' => 'array',
        'actif' => 'boolean',
    ];

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }

    public function mouvements(): HasMany
    {
        return $this->hasMany(Mouvement::class);
    }
}