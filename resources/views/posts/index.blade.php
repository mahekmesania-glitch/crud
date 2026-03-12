<!DOCTYPE html>
<html>
<head>
    <title>Posts CRUD</title>
</head>
<body>
    <h1>All Posts</h1>

    {{-- Only Admin can create posts --}}
    @role('admin')
        <a href="{{ route('posts.create') }}">Create Post</a>
    @endrole

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <ul>
        @foreach($posts as $post)
            <li>
                <a href="{{ route('posts.show', $post->id) }}">{{ $post->title }}</a>

                {{-- Admin can edit and delete --}}
                @role('admin')
                    <a href="{{ route('posts.edit', $post->id) }}">Edit</a>
                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                @endrole

                {{-- Normal users cannot edit/delete --}}
                @role('user')
                    <p>You cannot edit or delete posts.</p>
                @endrole
            </li>
        @endforeach
    </ul>
</body>
</html>