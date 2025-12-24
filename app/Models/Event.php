<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'judul',
        'deskripsi',
        'tanggal_event',
        'lokasi',
        'gambar',
    ];
    protected $guarded = ['id'];
    protected $with = ['category', 'user'];

    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected $appends = ['image_url'];
    public function getImageUrlAttribute()
    {
        if ($this->gambar) {
            return asset('img/' . $this->gambar);
        }
        return null; 
    }

}
