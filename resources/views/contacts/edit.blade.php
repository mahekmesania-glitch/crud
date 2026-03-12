<h2>Edit Contact</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form action="/contact/{{ $contact->id }}" method="POST">
    @csrf
    @method('PUT') <!-- Important: tells Laravel this is a PUT request -->

    <label for="name">Name:</label><br>
    <input type="text" name="name" id="name" value="{{ $contact->name }}" required><br><br>

    <label for="password">Password:</label><br>
    <input type="text" name="password" id="password" value="{{ $contact->password }}" required><br><br>

    <button type="submit" class="btn btn-primary">Update Contact</button>
</form>