<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\DB\Connection;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Throwable;

class ReservationController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $action === 'create'
            && $this->user->isLoggedIn()
            && $this->user->getRole() === 'customer';
    }

    public function index(Request $request): Response
    {
        return $this->redirect($this->url('home.reservations'));
    }

    public function create(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $serviceIds = $request->post('serviceIds');
        if (!is_array($serviceIds) || $serviceIds === []) {
            throw new HttpException(400, 'Vyberte aspoň jednu službu.');
        }

        $ids = [];
        foreach ($serviceIds as $serviceId) {
            if (!is_string($serviceId) && !is_int($serviceId)) {
                throw new HttpException(400, 'Výber služieb nie je platný.');
            }
            if (!ctype_digit((string)$serviceId) || (int)$serviceId < 1) {
                throw new HttpException(400, 'Výber služieb nie je platný.');
            }
            $ids[] = (int)$serviceId;
        }
        $ids = array_values(array_unique($ids));

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $statement = Connection::getInstance()->prepare(
            "SELECT id FROM services WHERE id IN ($placeholders)"
        );
        $statement->execute($ids);
        $existingIds = array_map('intval', $statement->fetchAll(\PDO::FETCH_COLUMN));
        if (count($existingIds) !== count($ids)) {
            throw new HttpException(400, 'Niektorá z vybraných služieb už nie je dostupná.');
        }

        $connection = Connection::getInstance();
        try {
            $connection->beginTransaction();
            $statement = $connection->prepare(
                'INSERT INTO reservations (user_id, service_id) VALUES (?, ?)'
            );
            foreach ($ids as $id) {
                $statement->execute([$this->user->getId(), $id]);
            }
            $connection->commit();
        } catch (Throwable $exception) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }
            throw $exception;
        }

        return $this->redirect($this->url('home.reservations'));
    }
}
