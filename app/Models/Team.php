<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = ['competition_id', 'coach_id', 'name'];

public function competition()
{
    return $this->belongsTo(Competition::class);
}

public function coach()
{
    return $this->belongsTo(User::class, 'coach_id');
}

public function players()
{
    return $this->hasMany(Player::class);
}
}
