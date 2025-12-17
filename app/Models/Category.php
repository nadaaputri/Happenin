<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Testing\Fluent\Concerns\Has;

class Category extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $fillable = [
        'nama',
        'slug',
        'ikon',
        'warna',
    ];

    public function events()
    {
        return $this->hasMany(Event::class);
    }
}
