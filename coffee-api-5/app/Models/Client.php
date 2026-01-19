<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'name',
        'email',
        'address',
        'phone',
        'remark',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class, 'client_id', 'id');
    }
}
