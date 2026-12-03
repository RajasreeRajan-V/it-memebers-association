<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Learner\BaseTrainingController;

class TrainingController extends BaseTrainingController
{
    protected string $portal   = 'employee';
    protected string $viewPath = 'employees.trainings';
    protected string $audience = 'employee';
}