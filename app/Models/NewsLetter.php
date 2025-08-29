<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsLetter extends Model
{
    protected $table = 'newsletters';
    protected $fillable = ['subject', 'message'];

    public function emailQueues()
    {
        return $this->hasMany(EmailQueue::class);
    }

    public function sends()
    {
        return $this->hasMany(NewsletterSend::class);
    }
}
