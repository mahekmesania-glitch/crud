<?php

namespace App\Actions\Post;

use App\Jobs\SendPostCreatedEmail;

class UpdatePostAction
{
    public function execute($post, array $data)
    {
        $post->update($data);

        // Send email after update
        SendPostCreatedEmail::dispatch($post, $data['email']);

        return $post;
    }
}