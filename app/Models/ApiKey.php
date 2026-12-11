<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ApiKey extends Model
{
    protected $fillable =
        [
            'uuid',
            'user_id',
            'name',
            'key'
        ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}