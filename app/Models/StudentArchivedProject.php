<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentArchivedProject extends Model
{
    protected $fillable = ['user_id', 'project_id'];

    public function project() { return $this->belongsTo(Project::class); }
}
