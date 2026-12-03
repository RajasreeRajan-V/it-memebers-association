<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Shared\BrowseWebinarsController;

class WebinarController extends BrowseWebinarsController
{
    protected string $viewPrefix  = 'students';
    protected string $routePrefix = 'student';
    protected string $indexRoute  = 'student.webinars.index';
}
