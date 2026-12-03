<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Books extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['isbn', 'title', 'author_id', 'publisher_id', 'publication_year', 'genre_id', 'created_at'];
    protected $primaryKey = 'isbn';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $casts = [
        'created_at' => 'datetime'
    ];

    public function author()
    {
        return $this->belongsTo(Authors::class, "author_id", "id");
    }

    public function genre()
    {
        return $this->belongsTo(Genres::class, "genre_id", "id");
    }
}
