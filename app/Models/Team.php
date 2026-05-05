<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Player;

class Team extends Model
{
    
public function players()
{
    return $this->hasMany(Player::class, 'teams_id');
}




     public function president()
    {
        return $this->belongsTo(President::class);
    }

}
