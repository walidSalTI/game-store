<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\GameVersion;
use App\Models\User;
use App\Models\Category;

class TestRecord extends Model
{
    protected $fillable = [
        'game_version_id',
        'tester_id',
        'accepted',
        'final_main_story_hours',
        'final_category_type',
        'final_notes',
        'published_at',
        'cteated_at',
        'updated_at'
    ];
    public function gameVersion(){
        return $this->belongsTo(GameVersion::class, 'game_version_id');
    }
    public function users(){
        return $this->belongsTo(User::class, 'tester_id');
    }
    public function categroy(){
        return $this->belongsTo(Category::class, 'final_category_type');
    }
}
