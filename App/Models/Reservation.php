<?php

namespace App\Models;

use Framework\Core\Model;

class Reservation extends Model
{
    protected static ?array $fillable = ['userId', 'serviceId'];

    public $id;
    public $userId;
    public $serviceId;
    public $createdAt;

    public static function getForUser(int $userId): array
    {
        return self::executeRawSQL(
            'SELECT reservations.id, reservations.created_at, services.name AS service_name, ' .
            'services.price, services.duration, providers.name AS provider_name ' .
            'FROM reservations ' .
            'JOIN services ON services.id = reservations.service_id ' .
            'JOIN providers ON providers.id = services.provider_id ' .
            'WHERE reservations.user_id = ? ORDER BY reservations.created_at DESC, reservations.id DESC',
            [$userId]
        );
    }
}
