<?php

namespace App\Models\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceFieldValue extends Model
{
    use SoftDeletes;
    protected $table = "service_field_values";
    protected $fillable = [
        'id',
        'service_id',
        'field_type_id',
        'field_name',
        'value',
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
