<?php

namespace App\Controllers;

use App\Models\Provider;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class ProviderController extends BaseController
{
    public function index(Request $request): Response
    {
        return $this->html([
            'providers' => Provider::getAll(orderBy: 'name ASC'),
        ]);
    }

    public function create(Request $request): Response
    {
        $provider = new Provider();

        if ($request->isPost()) {
            $provider->setFromRequest($request);
            $provider->save();

            return $this->redirect($this->url('provider.index'));
        }

        return $this->html([
            'provider' => $provider,
        ]);
    }

    public function edit(Request $request): Response
    {
        $id = (int)$request->get('id');
        $provider = Provider::getOne($id);

        if ($provider === null) {
            return $this->redirect($this->url('provider.index'));
        }

        if ($request->isPost()) {
            $provider->setFromRequest($request);
            $provider->save();

            return $this->redirect($this->url('provider.index'));
        }

        return $this->html([
            'provider' => $provider,
            'services' => $provider->getServices(),
        ]);
    }

    public function delete(Request $request): Response
    {
        $id = (int)$request->get('id');
        $provider = Provider::getOne($id);

        if ($provider !== null) {
            $provider->delete();
        }

        return $this->redirect($this->url('provider.index'));
    }
}
