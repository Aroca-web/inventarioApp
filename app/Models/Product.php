<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Product extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'description',
        'ticket',
        'user_name',
        'brand',
        'model',
        'serial',
        'status',
        'type',
        'localidad',
        'f_compra',
        'proveedor',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function histories()
    {
        return $this->hasMany(ProductHistory::class)->orderBy('assigned_at', 'desc');
    }
}
