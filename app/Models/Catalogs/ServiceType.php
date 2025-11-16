<?php

namespace App\Models\Catalogs;

use App\Models\Services\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceType extends Model
{
    use SoftDeletes;
    protected $table = "service_types";
    protected $fillable = [
        'id',
        'name',
        'status',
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

    public function fields()
    {
        return $this->hasMany(ServiceTypeField::class, 'service_type_id')
            ->where('is_active', 1)
            ->orderBy('priority');
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'service_type_id');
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
