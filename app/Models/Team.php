<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'logo', 'name', 'city', 'coach', 'player_count', 'stadium'
    ];

    public function players()
    {
        return $this->hasMany(Player::class);
    }
}