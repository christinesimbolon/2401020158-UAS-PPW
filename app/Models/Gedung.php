<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gedung extends Model
{
    use HasFactory;

    /**
     * Atribut yang boleh diisi massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
    ];

    /**
     * Satu gedung memiliki banyak ruang (hasMany).
     */
    public function ruangs(): HasMany
    {
        return $this->hasMany(Ruang::class);
    }
}
