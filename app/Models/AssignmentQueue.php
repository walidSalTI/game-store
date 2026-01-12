<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\GameVersion;
use App\Models\TriageRecords;

class AssignmentQueue extends Model
{
    protected $fillable = [
        'game_version_id',
        'triage_record_id',
        'status',
        'priority',
        'assigned_at',
        'claimed_at',
        'completed_at',
        'created_at',
        'updated_at'
    ];
    public function gameVersion(){
        return $this->belongTo(GameVersion::class,'game_version_id');
    }
    public function triageRecord(){
        return $this->belongTo(TriageRecords::class,'triage_record_id');
    }
    
}
