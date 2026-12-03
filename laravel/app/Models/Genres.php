<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Genres extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'genres';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id', 'name'];

    public function books()
    {
        return $this->hasMany(Books::class, "genre_id", "id");
    }

    public function genres_books()
    {
        return $this->hasMany(Books::class, 'genre_id', 'id');
    }
}
