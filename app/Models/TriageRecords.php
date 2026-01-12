<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Game;
use App\Models\User;
use App\Models\AssignmentQueue;
class TriageRecords extends Model
{
    protected $fillable = [
        'game_version_id',
        'brain_tester_id',
        'is_game',
        'main_story_estimate_hours',
        'main_story_confidence',
        'category_valid',
        'notes',
        'triage_status',
        'claimed_at',
        'completed_at'
    ];
    public function gameVersion(){
        return $this->belongsTo(GameVersion::class,'game_version_id');
    }
    public function users(){
        return $this->belongsToMany(User::class,'brain_tester_id');
    }
    public function assignmentQueue(){
        return $this->hasOne(AssignmentQueue::class,'triage_record_id');
    }

}
