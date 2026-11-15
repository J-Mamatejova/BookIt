<?php

namespace App\Models;

use Framework\Core\Model;

class Provider extends Model
{
    protected static array $columnsMap = [
        'provider_id' => 'providerId',
    ];

    protected static ?array $fillable = [
        'name',
        'address',
        'city',
        'description',
    ];

    public $id;
    public $name;
    public $address;
    public $city;
    public $description;

    /**
     * @return Service[]
     */
    public function getServices(): array
    {
        return $this->getAllRelated(Service::class, 'provider_id');
    }
}
