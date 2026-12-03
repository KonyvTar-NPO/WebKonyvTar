<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Authors extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'authors';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id', 'name'];

    public function books()
    {
        return $this->hasMany(Books::class, 'author_id', 'id');
    }
}
