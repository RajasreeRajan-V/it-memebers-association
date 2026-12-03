<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Shared\BrowseWebinarsController;

class WebinarController extends BrowseWebinarsController
{
    protected string $viewPrefix  = 'employees';
    protected string $routePrefix = 'employee';
    protected string $indexRoute  = 'employee.webinars';
}
