<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Team;
use App\Models\Goal;

class Player extends Model
{
    public function goals()
{
    return $this->hasMany(Goal::class, 'player_id');
}

    public function team()
{
    return $this->belongsTo(Team::class, 'team_id');
}
}
