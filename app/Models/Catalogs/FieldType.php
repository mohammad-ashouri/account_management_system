<?php

namespace App\Models\Catalogs;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FieldType extends Model
{
    protected $table = "field_types";
    protected $fillable = [
        'id',
        'name',
        'type',
    ];
}
