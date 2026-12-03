<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Learner\BaseTrainingController;

class TrainingController extends BaseTrainingController
{
    protected string $portal   = 'student';
    protected string $viewPath = 'students.trainings';
    protected string $audience = 'student';
}