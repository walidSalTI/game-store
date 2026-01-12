<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\GameVersion;
use App\Models\Task;


class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'short_description',
        'long_description',
        'category_id',
        'status',
        'developer_id',
        'slug',
        'image',
        'deleted_at'
    ];
    protected $appends = [
        'image_url'
    ];
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('/images/games/' . $this->image);
        } else {
            return null;
        }
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function gameVersions()
    {
        return $this->hasMany(GameVersion::class);
    }

    public function User()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
    public function Tasks()
    {
        return $this->hasMany(Task::class, 'game_id');
    }
    public function players()
    {
        return $this->belongsToMany(User::class, 'game_user')
            ->withPivot(['status', 'progress_percent', 'joined_at', 'last_played_at'])
            ->withTimestamps();
    }
}
