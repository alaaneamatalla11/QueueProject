<?php

namespace App\Http\Controllers;

use App\Jobs\SendNewsletterEmail;
use App\Models\EmailQueue;
use App\Models\Newsletter;
use App\Models\NewsLetter as ModelsNewsLetter;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function showForm()
    {
        return view('newsletter.form');
    }
    public function send(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $newsletter = Newsletter::create([
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        $subscribers = Subscriber::all();
        foreach ($subscribers as $subscriber) {
            EmailQueue::create([
                'newsletter_id' => $newsletter->id,
                'subscriber_email' => $subscriber->email,
                'status' => 'pending',
            ]);

            dispatch(new SendNewsletterEmail(
                $newsletter->id,
                $subscriber->email,
                $newsletter->subject,
                $newsletter->message

            ))->delay(now()->addSeconds(10));
        }

        return redirect()->route('dashboard')->with('success', 'You have successfully subscribed to the newsletter!');
    }

    public function dashboard()
    {
        $total   = EmailQueue::count();
        $sent    = EmailQueue::where('status', 'sent')->count();
        $pending = EmailQueue::where('status', 'pending')->count();
        $failed  = EmailQueue::where('status', 'failed')->count();

        $recent = Newsletter::latest()->take(7)->get()->map(function ($n) {
            $totalEmails   = EmailQueue::where('newsletter_id', $n->id)->count();
            $sentEmails    = EmailQueue::where('newsletter_id', $n->id)->where('status', 'sent')->count();
            $failedEmails  = EmailQueue::where('newsletter_id', $n->id)->where('status', 'failed')->count();

            $n->total   = $totalEmails;
            $n->delivered = $sentEmails;
            $n->failed = $failedEmails;

            return $n;
        });

        return view('newsletter.dashboard', compact('total', 'sent', 'pending', 'failed', 'recent'));
    }
}
