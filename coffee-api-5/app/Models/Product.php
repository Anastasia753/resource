<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'manufacture',
        'description',
        'description_all',
        'image',
        'price',
        'units',
    ];

    public function orders()
    {
        return $this->hasMany(OrderItem::class, 'product_id', 'id');
    }

    public function attributes()
    {
        return $this->belongsToMany(Attribute::class, 'product_attributes')
            ->withPivot('value')
            ->withTimestamps();
    }

    public function uploadFile($file)
    {
        if ($file) {
            $imageName = 'image' . $file->getClientOriginalName();
            $file->move(public_path('assets/images'), $imageName);

            $this->image = "images/$imageName";
            $this->save();
        }
    }
}
