<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
</head>
<body>
    <h1>Create Post</h1>
    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        <input type="text" name="title" placeholder="Title"><br>
        <textarea name="body" placeholder="Body"></textarea><br>
        <input type="email" name="email" placeholder="Recipient Email" required>
        <button type="submit">Save</button>
    </form>
    <a href="{{ route('posts.index') }}">Back</a>
</body>
</html>