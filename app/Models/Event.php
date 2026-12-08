<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $table = 'gg_events';

    protected $fillable = [
        'title',
        'description',
        'date',
        'price',
        'location',
        'max_participants',
        'image',
        'category_id'
    ];

    protected $casts = [
        'date' => 'datetime',
        'max_participants' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function getAvailableSpotsAttribute()
    {
        return $this->max_participants - $this->registrations()->count();
    }
}
