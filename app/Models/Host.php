<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Host extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'bio',
        'photo'
    ];

    // Relation: un host peut avoir plusieurs podcasts
    public function podcasts()
    {
        return $this->hasMany(Podcast::class);
    }
}
