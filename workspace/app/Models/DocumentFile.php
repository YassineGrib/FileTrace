<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentFile extends Model
{
    protected $fillable = [
        'document_id',
        'file_path',
        'original_filename',
        'file_size',
        'mime_type',
    ];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }
}
