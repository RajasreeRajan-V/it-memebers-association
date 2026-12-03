<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Concerns\HandlesWorkshopParticipation;
use App\Http\Controllers\Controller;

class WorkshopController extends Controller
{
    use HandlesWorkshopParticipation;

    protected function audience(): string    { return 'employee'; }
    protected function routePrefix(): string { return 'employee.workshops'; }
    protected function indexView(): string   { return 'employees.workshops.index'; }
}