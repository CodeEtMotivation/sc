<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Entity extends Model
{
    use HasFactory;

    protected $fillable = [
        'entitled',
        'label',
    ];

    /**
     * Get the memos that belong to the entity.
     */
    public function memos(): BelongsToMany
    {
        return $this->belongsToMany(Memo::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
