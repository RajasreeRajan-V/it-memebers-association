<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Concerns\HandlesWorkshopParticipation;
use App\Http\Controllers\Controller;

class WorkshopController extends Controller
{
    use HandlesWorkshopParticipation;

    protected function audience(): string    { return 'student'; }
    protected function routePrefix(): string { return 'student.workshops'; }
    protected function indexView(): string   { return 'students.workshops.index'; }
}