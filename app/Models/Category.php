<?php

namespace App\Models;

use App\Models\Task ;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //
    protected $fillable=['name'];
    public function tasks(){
        return $this->belongsToMany(Task::class,'task_category');
    }
}
