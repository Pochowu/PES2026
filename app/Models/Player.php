<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_id', 'photo', 'name', 'age', 'nationality', 
        'position', 'jersey_number', 'salary', 'weight', 
        'height', 'speed'
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}