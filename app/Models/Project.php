<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['name', 'description', 'status_id', 'start_date', 'end_date', 'budget', 'created_by'];

     public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }


    public function status()
    {
        return $this->belongsTo(ProjectStatus::class, 'status_id');
    }

    public function milestones()
    {
        return $this->hasMany(Milestone::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function files()
    {
        return $this->hasMany(ProjectFile::class);
    }
}
