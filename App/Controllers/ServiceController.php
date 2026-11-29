<?php

namespace App\Controllers;

use App\Models\Service;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class ServiceController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        if (!$this->user->isLoggedIn() || $this->user->getRole() !== 'provider') {
            return false;
        }

        if (in_array($action, ['index', 'create'], true)) {
            return $this->user->getProviderId() !== null;
        }

        if (in_array($action, ['edit', 'delete'], true)) {
            $service = Service::getOne((int)$request->get('id'));
            return $service !== null
                && (int)$service->providerId === $this->user->getProviderId();
        }

        return false;
    }

    public function index(Request $request): Response
    {
        return $this->html([
            'services' => Service::getAll(
                'provider_id = ?',
                [$this->user->getProviderId()],
                'name ASC'
            ),
        ]);
    }

    public function create(Request $request): Response
    {
        $service = new Service();

        if ($request->isPost()) {
            $service->setFromRequest($request, ['name', 'description', 'price', 'duration']);
            $service->providerId = $this->user->getProviderId();
            $service->save();

            return $this->redirect($this->url('service.index'));
        }

        return $this->html([
            'service' => $service,
        ]);
    }

    public function edit(Request $request): Response
    {
        $id = (int)$request->get('id');
        $service = Service::getOne($id);

        if ($service === null) {
            return $this->redirect($this->url('service.index'));
        }

        if ($request->isPost()) {
            $service->setFromRequest($request, ['name', 'description', 'price', 'duration']);
            $service->save();

            return $this->redirect($this->url('service.index'));
        }

        return $this->html([
            'service' => $service,
        ]);
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }
        $id = (int)$request->get('id');
        $service = Service::getOne($id);

        if ($service !== null) {
            $service->delete();
        }

        return $this->redirect($this->url('service.index'));
    }
}
