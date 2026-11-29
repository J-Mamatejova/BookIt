<?php

namespace App\Controllers;

use App\Configuration;
use Framework\Core\BaseController;
use Framework\DB\Connection;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use PDOException;

class AuthController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return in_array($action, ['index', 'login', 'register', 'logout'], true);
    }

    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    public function login(Request $request): Response
    {
        $message = null;
        if ($request->hasValue('submit')) {
            $username = $request->post('username');
            $password = $request->post('password');
            $authenticator = $this->app->getAuthenticator();

            if (is_string($username) && is_string($password) && $authenticator !== null
                && $authenticator->login(trim($username), $password)
            ) {
                return $this->redirect($this->userDestination());
            }
            $message = 'Používateľské meno alebo heslo nie je správne.';
        }

        return $this->html(compact('message'));
    }

    public function register(Request $request): Response
    {
        $message = null;
        $formValues = [
            'username' => '',
            'role' => 'customer',
            'provider_name' => '',
            'address' => '',
            'city' => '',
            'description' => '',
        ];
        if ($request->hasValue('submit')) {
            $usernameValue = $request->post('username');
            $password = $request->post('password');
            $passwordConfirm = $request->post('password_confirm');
            $role = $request->post('role');
            $providerNameValue = $request->post('provider_name');
            $addressValue = $request->post('address');
            $cityValue = $request->post('city');
            $descriptionValue = $request->post('description');
            $username = is_string($usernameValue) ? trim($usernameValue) : '';
            $providerName = is_string($providerNameValue) ? trim($providerNameValue) : '';
            $address = is_string($addressValue) ? trim($addressValue) : '';
            $city = is_string($cityValue) ? trim($cityValue) : '';
            $description = is_string($descriptionValue) ? trim($descriptionValue) : '';
            $formValues = [
                'username' => $username,
                'role' => is_string($role) ? $role : 'customer',
                'provider_name' => $providerName,
                'address' => $address,
                'city' => $city,
                'description' => $description,
            ];

            if ($username === '' || strlen($username) > 190) {
                $message = 'Zadajte používateľské meno alebo e-mail (najviac 190 znakov).';
            } elseif (!is_string($password) || strlen($password) < 8) {
                $message = 'Heslo musí obsahovať aspoň 8 znakov.';
            } elseif (!is_string($passwordConfirm) || $password !== $passwordConfirm) {
                $message = 'Zadané heslá sa nezhodujú.';
            } elseif (!in_array($role, ['customer', 'provider'], true)) {
                $message = 'Vyberte platný typ účtu.';
            } elseif ($role === 'provider'
                && ($providerName === '' || $address === '' || $city === '')
            ) {
                $message = 'Pre poskytovateľa vyplňte názov, adresu a mesto.';
            } elseif (strlen($providerName) > 150 || strlen($address) > 255 || strlen($city) > 100) {
                $message = 'Niektorý údaj poskytovateľa je príliš dlhý.';
            } else {
                $connection = Connection::getInstance();
                try {
                    $connection->beginTransaction();
                    $providerId = null;
                    if ($role === 'provider') {
                        $statement = $connection->prepare(
                            'INSERT INTO providers (name, address, city, description) VALUES (?, ?, ?, ?)'
                        );
                        $statement->execute([$providerName, $address, $city, $description]);
                        $providerId = (int)$connection->lastInsertId();
                    }

                    $statement = $connection->prepare(
                        'INSERT INTO users (username, password, role, provider_id) VALUES (?, ?, ?, ?)'
                    );
                    $statement->execute([
                        $username,
                        password_hash($password, PASSWORD_DEFAULT),
                        $role,
                        $providerId,
                    ]);
                    $connection->commit();

                    $authenticator = $this->app->getAuthenticator();
                    if ($authenticator !== null && $authenticator->login($username, $password)) {
                        return $this->redirect($this->userDestination());
                    }
                    return $this->redirect(Configuration::LOGIN_URL);
                } catch (PDOException $exception) {
                    if ($connection->inTransaction()) {
                        $connection->rollBack();
                    }
                    if ($exception->getCode() === '23000') {
                        $message = 'Používateľské meno alebo e-mail už niekto používa.';
                    } else {
                        throw $exception;
                    }
                }
            }
        }

        return $this->html(compact('message', 'formValues'));
    }

    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()?->logout();
        return $this->redirect($this->url('home.index'));
    }

    private function userDestination(): string
    {
        return $this->app->getAppUser()->getRole() === 'provider'
            ? $this->url('service.index')
            : $this->url('home.index');
    }
}
