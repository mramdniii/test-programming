<?php

namespace App\Models;

use App\Models\Topic;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dataset extends Model
{
    protected $fillable = [
        'id_topik',
        'nama_dataset',
        'meta_data_json',
        'metadata_info',
        'files',
        'last_update',
    ];

    protected $casts = [
        'meta_data_json' => 'array',
        'last_update' => 'datetime',
    ];

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class, 'id_topik', 'id_topik');
    }
}
