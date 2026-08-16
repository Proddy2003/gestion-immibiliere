<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'nom', 'prenom', 'email', 'telephone',
        'role', 'avatar', 'password',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'last_login_at'     => 'datetime',
    ];

    // ── Accesseurs ────────────────────────────────────────────
    public function getNomCompletAttribute(): string
    {
        return "{$this->prenom} {$this->nom}";
    }

    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->nom_complet) . '&background=185FA5&color=fff';
    }

    // ── Vérificateurs de rôle ─────────────────────────────────
    public function isAgent(): bool       { return $this->role === 'agent'; }
    public function isProprietaire(): bool{ return $this->role === 'proprietaire'; }
    public function isClient(): bool      { return $this->role === 'client'; }
    public function isComptable(): bool   { return $this->role === 'comptable'; }
    public function isAdmin(): bool       { return $this->role === 'admin'; }

    // ── Relations ─────────────────────────────────────────────
    /** Biens publiés par ce propriétaire */
    public function biens()
    {
        return $this->hasMany(Bien::class);
    }

    /** Visites demandées par ce client */
    public function visites()
    {
        return $this->hasMany(Visite::class, 'client_id');
    }

    /** Visites gérées par cet agent */
    public function visitesAgent()
    {
        return $this->hasMany(Visite::class, 'agent_id');
    }

    /** Transactions de ce client */
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'client_id');
    }

    /** Paiements effectués */
    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'client_id');
    }

    /** Dépenses saisies par ce comptable */
    public function depenses()
    {
        return $this->hasMany(Depense::class, 'comptable_id');
    }

    /** Reversements traités par ce comptable */
    public function reversementsTraites()
    {
        return $this->hasMany(Reversement::class, 'comptable_id');
    }

    /** Reversements perçus par ce propriétaire */
    public function reversements()
    {
        return $this->hasMany(Reversement::class, 'proprietaire_id');
    }

    /** Favoris */
    public function favoris()
    {
        return $this->hasMany(Favori::class);
    }

    public function biensFavoris()
    {
        return $this->belongsToMany(Bien::class, 'favoris');
    }
}
