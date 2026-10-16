<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'posts';

    protected $fillable = [
        'judul',
        'isi',
        'slug',
        'thumbnail',
        'status',
        'user_id',
        'category_id',
        'published_at',
        'views',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    protected $dates = [
        'deleted_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS & MUTATORS
    |--------------------------------------------------------------------------
    */

    public function getPublishedAtFormattedAttribute()
    {
        return $this->published_at
            ? $this->published_at->format('d M Y H:i')
            : '-';
    }

    public function getExcerptAttribute()
    {
        return Str::limit(strip_tags($this->isi), 150);
    }

    public function setJudulAttribute($value)
    {
        $this->attributes['judul'] = $value;

        if (!isset($this->attributes['slug']) || $this->isDirty('judul')) {
            $this->attributes['slug'] = Str::slug($value);
        }
    }
}