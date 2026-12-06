<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use App\Security\Access;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class AdminController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return Access::isAdmin($this->user);
    }

    public function index(Request $request): Response
    {
        return $this->html();
    }
}
