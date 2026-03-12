<?php

namespace App\Services;

use App\Models\Post;

class PostService
{
    public function create(array $data)
    {
        // We just pass data, mutators do the transformations automatically
        return Post::create($data);
    }

    public function update(Post $post, array $data)
    {
        $post->update($data);
        return $post;
    }
}