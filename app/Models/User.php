<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable implements FilamentUser
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'actif'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'actif' => 'boolean',
    ];

    const ROLES = [
        'gestionnaire'       => 'Gestionnaire Stocks',
        'responsable_achats' => 'Responsable Achats',
        'directeur'          => 'Directeur',
        'caissier'           => 'Caissier/Vendeur',
        'admin'              => 'Administrateur',
    ];

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->actif;
    }

    public function entrepotResponsable(): HasMany
    {
        return $this->hasMany(Entrepot::class, 'responsable_id');
    }

    public function mouvements(): HasMany
    {
        return $this->hasMany(Mouvement::class);
    }

    public function commandesCreees(): HasMany
    {
        return $this->hasMany(CommandeAchat::class, 'created_by');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isDirecteur(): bool
    {
        return in_array($this->role, ['admin', 'directeur']);
    }

    public function peutGererStock(): bool
    {
        return in_array($this->role, ['admin', 'gestionnaire']);
    }

    public function peutGererAchats(): bool
    {
        return in_array($this->role, ['admin', 'responsable_achats']);
    }

    public function peutVoirRapports(): bool
    {
        return in_array($this->role, ['admin', 'directeur']);
    }

    public function estAdmin(): bool
    {
        return $this->role === 'admin';
    }
}