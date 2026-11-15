<?php

namespace App\Models;

use Framework\Core\Model;

class Service extends Model
{
    protected static array $columnsMap = [
        'provider_id' => 'providerId',
    ];

    protected static ?array $fillable = [
        'name',
        'description',
        'price',
        'duration',
        'providerId',
    ];

    public $id;
    public $name;
    public $description;
    public $price;
    public $duration;
    public $providerId;

    public function getProvider(): ?Provider
    {
        return $this->getOneRelated(Provider::class, 'provider_id');
    }
}
