<?php

namespace App\Actions\Post;

use App\Models\Post;
use App\Jobs\SendPostCreatedEmail;

class CreatePostAction
{
    public function execute(array $data)
    {
        // 1️⃣ Create the post first
        $post = Post::create($data);

        // 2️⃣ Dispatch the email job to run in the background
        SendPostCreatedEmail::dispatch($post, $post->email);

        /* This tells Laravel: “Hey, there’s a job to send an email. Please handle it later.”

        The job is not run immediately—it’s added to the jobs table (queue). */

        // 3️⃣ Return the created post
        return $post;
    }
}