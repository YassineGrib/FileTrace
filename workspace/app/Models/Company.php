<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = ['name', 'description', 'phone', 'email'];

    public function subsidiaries()
    {
        return $this->hasMany(Subsidiary::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
