<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RefreshSession extends Model
{
    public const UPDATED_AT = null;

    public $incrementing = false;
    protected $primaryKey = 'session_id';
    protected $keyType = 'string';
    protected $fillable = ['session_id', 'user_id', 'refresh_token_hash', 'expires_at', 'revoked_at'];
    protected $casts = ['expires_at' => 'datetime', 'revoked_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
