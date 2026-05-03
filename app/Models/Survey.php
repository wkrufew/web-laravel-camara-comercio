<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'observation', 'status', 'is_synced', 'synced_at', 'user_id', 'latitude', 'longitude', 'creation', 'ending'
    ];

    //Formatea la fecha al ingresar y al recibir
    protected $casts = [
        'creation' => 'datetime:Y-m-d H:i:s',
        'ending' => 'datetime:Y-m-d H:i:s',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /* public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    } */

    public function responses()
    {
        return $this->hasMany(Response::class);
    }

    /* public function versions()
    {
        return $this->hasMany(SurveyVersion::class);
    } */

    /* public function getCreationAttribute($value)
    {
        return Carbon::parse($value)->format('Y-m-d H:i:s');
    } */
}
