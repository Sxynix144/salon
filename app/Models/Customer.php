<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $primaryKey = 'customer_id';
       protected $table = 'customers';
    protected $fillable = [
        'first_name',
        'last_name',
        'contact',
        'email',
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'customer_id', 'customer_id');
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
}