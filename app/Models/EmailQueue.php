<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailQueue extends Model
{
    protected $table = 'email_queues';

    protected $fillable = [
        'newsletter_id',
        'subscriber_email',
        'status',
        'error_message',
        'attempts'
    ];

    public function newsletter()
    {
        return $this->belongsTo(Newsletter::class);
    }


    public function subscriber()
    {
        return $this->belongsTo(Subscriber::class);
    }
}
