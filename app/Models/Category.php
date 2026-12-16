<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];
    protected $hidden = ['id'];
    protected $guarded = ['id'];

    public function users()
    {
        return $this->belongsToMany(Category::class)
            ->withPivot('description', 'status', 'priority')
            ->withTimestamps();
    }
}
