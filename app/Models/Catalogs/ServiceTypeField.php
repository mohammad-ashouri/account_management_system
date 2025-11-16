<?php

namespace App\Models\Catalogs;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceTypeField extends Model
{
    use SoftDeletes;
    protected $table = "service_type_fields";
    protected $fillable = [
        'id',
        'service_type_id',
        'field_id',
        'is_active',
        'is_required',
        'min',
        'max',
        'default_value',
        'priority',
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

    public function serviceTypeInfo(): BelongsTo
    {
        return $this->belongsTo(ServiceType::class, 'service_type_id');
    }
    public function fieldInfo(): BelongsTo
    {
        return $this->belongsTo(Field::class, 'field_id');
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
