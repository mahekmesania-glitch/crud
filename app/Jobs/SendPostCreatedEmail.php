<?php

namespace App\Jobs;

use App\Mail\PostCreatedMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendPostCreatedEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $post;

    public function __construct($post)
    {
        $this->post = $post;
    }

    public function handle()
    {
        Mail::to($this->post->email)
            ->send(new PostCreatedMail($this->post));
    }

     public function build()
    {
        return $this->subject('New Post Created')
                    ->markdown('emails.posts.created');
    }
}