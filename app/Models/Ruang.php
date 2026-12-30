<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ruang extends Model
{
    use HasFactory;

    /**
     * Atribut yang boleh diisi massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'kode',
        'nama',
        'gedung_id',
    ];

    /**
     * Satu ruang dimiliki oleh satu gedung (belongsTo).
     */
    public function gedung(): BelongsTo
    {
        return $this->belongsTo(Gedung::class);
    }
}
