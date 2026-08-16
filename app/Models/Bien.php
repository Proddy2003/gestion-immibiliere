<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bien extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'reference', 'nom', 'type', 'operation',
        'prix', 'description', 'ville', 'quartier', 'adresse',
        'surface', 'chambres', 'salles_bain', 'etage',
        'parking', 'climatisation', 'meuble',
        'statut', 'statut_validation', 'motif_rejet', 'nb_vues',
    ];

    protected $casts = [
        'parking'       => 'boolean',
        'climatisation' => 'boolean',
        'meuble'        => 'boolean',
        'prix'          => 'decimal:2',
        'surface'       => 'decimal:2',
    ];

    // ── Boot : génération référence automatique ──────────────
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($bien) {
            $last = static::withTrashed()->latest('id')->first();
            $num  = $last ? $last->id + 1 : 1;
            $bien->reference = 'ISI-' . str_pad($num, 4, '0', STR_PAD_LEFT);
        });
    }

    // ── Accesseurs ───────────────────────────────────────────
    public function getPrixFormatteAttribute(): string
    {
        return number_format($this->prix, 0, ',', ' ') . ' FCFA';
    }

    public function getPrixLabelAttribute(): string
    {
        return number_format($this->prix, 0, ',', ' ')
            . ' FCFA'
            . ($this->operation === 'location' ? ' / mois' : '');
    }

    public function getImagePrincipaleAttribute(): ?string
    {
        $img = $this->images()->where('principale', true)->first()
            ?? $this->images()->first();
        return $img ? asset('storage/' . $img->chemin) : $this->placeholderImage();
    }

    // Placeholder SVG inline coloré selon le type (aucune dépendance à un fichier statique)
    private function placeholderImage(): string
    {
        [$bg, $fg, $label] = match ($this->type) {
            'villa'    => ['#e0f7ef', '#17a876', 'Villa'],
            'terrain'  => ['#fef3dc', '#e08c1a', 'Terrain'],
            'bureau'   => ['#f0effe', '#6c5ce7', 'Bureau'],
            'commerce' => ['#fdecea', '#c0392b', 'Commerce'],
            default    => ['#e8f2fd', '#1a6fc4', 'Appartement'],
        };

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300">'
            . '<rect width="400" height="300" fill="'.$bg.'"/>'
            . '<path d="M200 95 L145 140 L145 205 L175 205 L175 170 L225 170 L225 205 L255 205 L255 140 Z" fill="'.$fg.'" opacity=".65"/>'
            . '<text x="200" y="235" font-family="Arial, sans-serif" font-size="16" fill="'.$fg.'" text-anchor="middle">'.$label.'</text>'
            . '</svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    public function getStatutLabelAttribute(): string
    {
        return match ($this->statut) {
            'libre'          => 'Libre',
            'occupe'         => 'Occupé',
            'sous_compromis' => 'Sous compromis',
            'vendu_loue'     => 'Vendu / Loué',
            default          => $this->statut,
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return ucfirst($this->type);
    }

    public function getStatutValidationLabelAttribute(): string
    {
        return match ($this->statut_validation) {
            'en_attente' => 'En attente',
            'valide'     => 'Validé',
            'rejete'     => 'Rejeté',
            'desactive'  => 'Désactivé',
            default      => $this->statut_validation,
        };
    }

    /** Le bien est-il gouverné par un contrat en cours ou finalisé ? Si oui, son statut d'occupation
     *  ne doit plus être modifiable à la main : il ne peut changer que via le cycle du contrat. */
    public function transactionActive(): ?Transaction
    {
        return $this->transactions()
            ->whereIn('statut', ['en_cours', 'finalisee'])
            ->latest()
            ->first();
    }

    public function estValide(): bool
    {
        return $this->statut_validation === 'valide';
    }

    public function estEnAttente(): bool
    {
        return $this->statut_validation === 'en_attente';
    }

    public function estRejete(): bool
    {
        return $this->statut_validation === 'rejete';
    }

    // ── Scopes ───────────────────────────────────────────────
    public function scopeDisponible($query)
    {
        return $query->where('statut', 'libre')
            ->where('statut_validation', 'valide');
    }

    public function scopeLocation($query)
    {
        return $query->where('operation', 'location');
    }

    public function scopeVente($query)
    {
        return $query->where('operation', 'vente');
    }

    public function scopeRecherche($query, $terme)
    {
        return $query->where(function ($q) use ($terme) {
            $q->where('nom', 'ilike', "%{$terme}%")
                ->orWhere('ville', 'ilike', "%{$terme}%")
                ->orWhere('quartier', 'ilike', "%{$terme}%")
                ->orWhere('description', 'ilike', "%{$terme}%");
        });
    }

    // ── Relations ────────────────────────────────────────────
    public function proprietaire()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function images()
    {
        return $this->hasMany(ImageBien::class)->orderBy('ordre');
    }

    public function visites()
    {
        return $this->hasMany(Visite::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }

    public function favorisUsers()
    {
        return $this->belongsToMany(User::class, 'favoris');
    }

    public function isFavoriDe(int $userId): bool
    {
        return $this->favorisUsers()->where('user_id', $userId)->exists();
    }
}
