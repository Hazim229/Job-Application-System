<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    // IMPORTANT: Tell Laravel to use the new table name
    protected $table = 'job_postings';

    protected $fillable = ['user_id', 'title', 'company', 'location', 'type', 'salary', 'description'];

    public function applications() {
    return $this->hasMany(Application::class);
}
}
