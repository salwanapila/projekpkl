<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PdfLog extends Model
{
    protected $table = 'pdf_logs';

    protected $fillable = [
        'type',
        'pengaliran_id',
        'user_identifier',
        'printed_at',
    ];

    protected $casts = [
        'printed_at' => 'datetime',
    ];

    public function pengaliran(): BelongsTo
    {
        return $this->belongsTo(Pengaliran::class);
    }
}
