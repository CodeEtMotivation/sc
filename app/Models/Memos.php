<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Memos extends Model
{
    use HasFactory;

    protected $fillable = [
        'object',
        'content',
        'user_id', // N'oubliez pas d'ajouter user_id ici
    ];

    /**
     * Get the user that owns the memo.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function entities(): BelongsToMany
    {
        return $this->belongsToMany(Entity::class);
    }
}
