<?php

namespace App\Controllers;

use App\Models\Provider;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class ProviderController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        if (!$this->user->isLoggedIn() || $this->user->getRole() !== 'provider') {
            return false;
        }

        if ($action === 'index') {
            return $this->user->getProviderId() !== null;
        }

        if ($action === 'edit') {
            return (int)$request->get('id') === $this->user->getProviderId();
        }

        return false;
    }

    public function index(Request $request): Response
    {
        return $this->html([
            'providers' => [Provider::getOne($this->user->getProviderId())],
        ]);
    }

    public function create(Request $request): Response
    {
        $provider = new Provider();

        if ($request->isPost()) {
            $provider->setFromRequest($request, ['name', 'address', 'city', 'description']);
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
            $provider->setFromRequest($request, ['name', 'address', 'city', 'description']);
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
