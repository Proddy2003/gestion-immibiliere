<?php
// ╔══════════════════════════════════╗
// ║  app/Models/ImageBien.php        ║
// ╚══════════════════════════════════╝
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ImageBien extends Model
{
    use HasFactory;
    protected $table    = 'images_biens';
    protected $fillable = ['bien_id', 'chemin', 'principale', 'ordre'];
    protected $casts    = ['principale' => 'boolean'];

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->chemin);
    }

    public function bien() { return $this->belongsTo(Bien::class); }
}
