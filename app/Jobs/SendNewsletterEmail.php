<?php

namespace App\Jobs;

use App\Mail\NewsletterMail;
use App\Models\EmailQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendNewsletterEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $newsletterId, $subscriberEmail, $subject, $messageContent;
    public $tries = 3;
    public $backoff = 300;

    public function __construct($newsletterId, $subscriberEmail, $subject, $messageContent)
    {
        $this->newsletterId = $newsletterId;
        $this->subscriberEmail = $subscriberEmail;
        $this->subject = $subject;
        $this->messageContent = $messageContent;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $row = EmailQueue::where('newsletter_id', $this->newsletterId)
            ->where('subscriber_email', $this->subscriberEmail)
            ->first();

        if (! $row) {
            return;
        }

        if (in_array($row->status, ['sent', 'permanently_failed'])) {
            return;
        }

        $row->update([
            'status' => 'processing'
        ]);

        try {
            Mail::to($this->subscriberEmail)->send(
                new NewsletterMail($this->subject, $this->messageContent)
            );

            $row->update([
                'status' => 'sent'
            ]);
        } catch (\Exception $e) {
            $row->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'attempts' => $row->attempts + 1
            ]);
            throw $e;
        }
    }
}
