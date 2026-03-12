<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
</head>
<body>
    @role('admin')
        <h1>Edit Post</h1>
        <form action="{{ route('posts.update', $post->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Title:</label><br>
            <input type="text" name="title" value="{{ $post->title }}"><br><br>

            <label>Body:</label><br>
            <textarea name="body">{{ $post->body }}</textarea><br><br>

            <label>Email:</label><br>
            <input type="email" name="email" value="{{ $post->email }}"><br><br>

            <button type="submit">Update</button>
        </form>
        <a href="{{ route('posts.index') }}">Back</a>
    @else
        <p>You do not have permission to edit posts.</p>
        <a href="{{ route('posts.index') }}">Back to Posts</a>
    @endrole
</body>
</html>