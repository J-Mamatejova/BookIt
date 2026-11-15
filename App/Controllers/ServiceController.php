<?php

namespace App\Controllers;

use App\Models\Service;
use App\Models\Provider;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class ServiceController extends BaseController
{
    public function index(Request $request): Response
    {
        return $this->html([
            'services' => Service::getAll(orderBy: 'name ASC'),
        ]);
    }

    public function create(Request $request): Response
    {
        $service = new Service();

        if ($request->isPost()) {
            $service->setFromRequest($request);
            $service->save();

            return $this->redirect($this->url('service.index'));
        }

        return $this->html([
            'service' => $service,
            'providers' => Provider::getAll(orderBy: 'name ASC'),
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
            $service->setFromRequest($request);
            $service->save();

            return $this->redirect($this->url('service.index'));
        }

        return $this->html([
            'service' => $service,
            'providers' => Provider::getAll(orderBy: 'name ASC'),
        ]);
    }

    public function delete(Request $request): Response
    {
        $id = (int)$request->get('id');
        $service = Service::getOne($id);

        if ($service !== null) {
            $service->delete();
        }

        return $this->redirect($this->url('service.index'));
    }
}
