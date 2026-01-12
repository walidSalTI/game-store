<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\TestRecord;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, HasApiTokens;
    protected $guard_name = 'api';
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // === Relationships ===

    // A user can upload many games
    public function uploadedGames()
    {
        return $this->hasMany(Game::class, 'uploaded_by');
    }

    // A user can upload many game versions
    public function uploadedVersions()
    {
        return $this->hasMany(GameVersion::class, 'uploaded_by');
    }

    // A user can be a tester or brain tester with many triage records
    public function triageRecords()
    {
        return $this->hasMany(TriageRecords::class, 'tester_id');
    }
    public function testRecords()
    {
        return $this->hasMany(TestRecord::class, 'tester_id');
    }
    public function games()
    {
        return $this->belongsToMany(Game::class, 'game_user')
            ->withPivot(['status', 'progress_percent', 'joined_at', 'last_played_at'])
            ->withTimestamps();
    }
    public function tasks()
    {
        return $this->belongsToMany(Task::class, 'player_task', 'user_id', 'task_id')
            ->withPivot('achieved', 'achieved_at','points','rewarded') 
            ->withTimestamps();
    }
    public function account()
    {
        return $this->hasOne(Account::class);
    }

    public function coupons()
    {
        return $this->belongsToMany(Coupon::class)->withPivot('is_used')->withTimestamps();
    }
    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }
}
