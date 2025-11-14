<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Podcast extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'host_id'
    ];

    // Relation: podcast appartient à un host
    public function host()
    {
        return $this->belongsTo(Host::class);
    }

    // Relation: podcast a plusieurs épisodes
    public function episodes()
    {
        return $this->hasMany(Episode::class);
    }
}
