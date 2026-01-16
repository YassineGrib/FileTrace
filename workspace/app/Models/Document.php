<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'reference_number',
        'title',
        'company_id',
        'subsidiary_id',
        'sender',
        'recipient',
        'correspondence_number',
        'correspondence_date',
        'registration_date',
        'document_type',
        'language',
        'confidentiality_level',
        'has_stamp',
        'keywords',
        'description',
        'notes',
        'physical_location',
    ];

    protected $casts = [
        'correspondence_date' => 'date',
        'registration_date' => 'date',
        'has_stamp' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function subsidiary()
    {
        return $this->belongsTo(Subsidiary::class);
    }

    public function files()
    {
        return $this->hasMany(DocumentFile::class);
    }
}
