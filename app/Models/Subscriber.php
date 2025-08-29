<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    protected $fillable = ['email'];

    public function emailQueues()
    {
        return $this->hasMany(EmailQueue::class);
    }
    public function newsletters()
    {
        return $this->belongsToMany(Newsletter::class);
    }
}
