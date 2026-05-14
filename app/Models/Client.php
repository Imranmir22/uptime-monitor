<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email'];

    public function websites(): HasMany
    {
        return $this->hasMany(Website::class);
    }

    public function activeWebsites(): HasMany
    {
        return $this->hasMany(Website::class)
            ->where('is_active', true)
            ->limit(10);
    }
}
