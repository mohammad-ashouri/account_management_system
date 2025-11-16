<?php

namespace App\Models\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class UsedIn extends Model
{
    use SoftDeletes;
    protected $table = "used_ins";
    protected $fillable = [
        'id',
        'service_id',
        'name',
        'info',
        'adder',
        'editor',
    ];

    protected $hidden = [
        'adder',
        'editor',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function serviceInfo(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function adderInfo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'adder');
    }

    public function editorInfo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'editor');
    }
}
