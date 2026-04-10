<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_produk',
        'kategori',
        'harga',
        'stok',
        'is_available',
        'has_spice_levels',
        'foto'
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'stok' => 'integer',
        'is_available' => 'boolean',
        'has_spice_levels' => 'boolean',
    ];

    // Accessor untuk stok terbatas
    public function getIsStokTerbatasAttribute()
    {
        return $this->stok <= 10 && $this->stok > 0;
    }

    public function getIsStokTerakhirAttribute()
    {
        return $this->stok === 1;
    }

    // Scope untuk kategori
    public function scopeKategori($query, $kategori)
    {
        return $query->where('kategori', $kategori);
    }

    // Scope untuk available
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }
}
