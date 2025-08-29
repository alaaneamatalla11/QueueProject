<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterSend extends Model
{
    protected $fillable = ['newsletter_id', 'subscriber_id', 'status', 'sent_at'];

    public function newsletter()
    {
        return $this->belongsTo(Newsletter::class);
    }
    public function subscriber()
    {
        return $this->belongsTo(Subscriber::class);
    }
}
