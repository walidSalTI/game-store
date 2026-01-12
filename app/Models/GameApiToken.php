<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameApiToken extends Model
{
    protected $fillable = ['game_id','name','token_hash','last_used_at','revoked_at'];
    protected $casts = ['last_used_at' => 'datetime', 'revoked_at' => 'datetime'];

    public function isRevoked(): bool { return ! is_null($this->revoked_at); }
}