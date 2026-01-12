<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Game;
use App\Models\Platform;
use App\Models\TriageRecords;
use App\Models\User;
use App\Models\AssignmentQueue;
use App\Models\TestRecord;

class GameVersion extends Model
{

    protected $fillable = [
        'game_id',
        'version_string',
        'file_path',
        'file_size_bytes',
        'platform_id',
        'auto_check_status',
        'auto_check_report',
        'uploaded_by',
        'uploaded_at',
        'deleted_at'
    ];

    protected $casts = [
        'auto_check_report' => 'array',
        'uploaded_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function game()
    {
        return $this->belongsTo(Game::class,'game_id');
    }

    public function platform()
    {
        return $this->belongsTo(Platform::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
    public function triageRecord()
    {
        return $this->hasOne(triageRecords::class, 'game_version_id');
    }
    public function assignmentQueue(){
        return $this->hasOne(AssignmentQueue::class,'game_version_id');
    }
    public function testRecord(){
        return $this->hasOne(TestRecord::class,'game_version_id');
    }
}
