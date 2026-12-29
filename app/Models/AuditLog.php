<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    public const UPDATED_AT = null;

    protected $primaryKey = 'audit_log_id';
    protected $fillable = ['actor_user_id', 'action', 'entity_type', 'entity_id'];

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_user_id', 'user_id');
    }
}
