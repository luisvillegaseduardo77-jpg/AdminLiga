<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Player;

class Goal extends Model
{
    public function game()
    {
        return $this->hasMany(Game::class);
    }

   public function player()
{
    return $this->belongsTo(Player::class, 'player_id');
}
}