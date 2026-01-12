<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'name',
        'description',
        'reward',
        'status',
        'game_id',
    ];

    public function game()
    {
        return $this->belongsTo(Game::class, 'game_id');
    }
    public function users()
    {
        return $this->belongsToMany(User::class, 'player_task', 'task_id', 'user_id')
            ->withPivot('achieved', 'achieved_at', 'points','rewarded')
            ->withTimestamps();
    }
}
