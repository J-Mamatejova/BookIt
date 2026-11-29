<?php

namespace App\Controllers;

use App\Models\Provider;
use App\Models\Reservation;
use App\Models\Service;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class HomeController
 * Handles actions related to the home page and other public actions.
 *
 * This controller includes actions that are accessible to all users, including a default landing page and a contact
 * page. It provides a mechanism for authorizing actions based on user permissions.
 *
 * @package App\Controllers
 */
class HomeController extends BaseController
{
    /**
     * Keeps public pages open and limits reservation history to customers.
     *
     * @param string $action The action name to authorize.
     * @return bool Whether the current user may access the requested action.
     */
    public function authorize(Request $request, string $action): bool
    {
        if ($action === 'reservations') {
            return $this->user->isLoggedIn() && $this->user->getRole() === 'customer';
        }
        return in_array($action, ['index', 'detail', 'contact'], true);
    }

    /**
     * Displays the default home page.
     *
     * This action serves the main HTML view of the home page.
     *
     * @return Response The response object containing the rendered HTML for the home page.
     */
    public function index(Request $request): Response
    {
        return $this->html([
            'services' => Service::getAll(orderBy: 'name ASC'),
            'providers' => Provider::getAll(orderBy: 'name ASC'),
        ]);
    }

    public function reservations(Request $request): Response
    {
        return $this->html([
            'reservations' => Reservation::getForUser($this->user->getId()),
        ]);
    }

    /**
     * Displays the provider detail and booking page.
     *
     * @return Response The response object containing the rendered detail view.
     */
    public function detail(Request $request): Response
    {
        return $this->html();
    }

    /**
     * Displays the contact page.
     *
     * This action serves the HTML view for the contact page, which is accessible to all users without any
     * authorization.
     *
     * @return Response The response object containing the rendered HTML for the contact page.
     */
    public function contact(Request $request): Response
    {
        return $this->html();
    }
}
