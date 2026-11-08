<?php

namespace App\Models;

use Framework\Core\Model;

class Service extends Model
{
    protected static ?array $fillable = [
        'name',
        'description',
        'price',
        'duration',
    ];

    public $id;
    public $name;
    public $description;
    public $price;
    public $duration;
}
