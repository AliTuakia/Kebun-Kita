<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Raw bytes of one plant photo.
 *
 * Kept apart from Tanaman on purpose: index pages select every column of
 * "tanaman", and a MEDIUMBLOB in that table would be fetched on every listing.
 */
class GambarTanaman extends Model
{
    protected $table = 'tanaman_gambar';

    protected $primaryKey = 'id_tanaman';

    public $incrementing = false;

    protected $fillable = [
        'id_tanaman',
        'mime',
        'data',
    ];

    /**
     * @return BelongsTo<Tanaman, $this>
     */
    public function tanaman(): BelongsTo
    {
        return $this->belongsTo(Tanaman::class, 'id_tanaman', 'id_tanaman');
    }
}
