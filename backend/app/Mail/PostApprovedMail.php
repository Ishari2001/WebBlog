<?php

namespace App\Mail;

use App\Models\Post;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PostApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $post;
    public $recipient;

   public function __construct(Post $post, User $recipient)
{
    $this->post = $post->load('user'); // Ensures post->user is loaded
    $this->recipient = $recipient;
}
    public function build()
    {
        return $this->subject('✅ New Approved Post by ' . $this->post->user->name)
                    ->view('emails.post-approved');
    }
}
