

<h2>Add New Contact</h2>

<!-- Show success message -->
@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<!-- Contact Form -->
<form action="/contact" method="POST">
    @csrf <!-- Security token for form -->

    <label for="name">Name:</label><br>
    <input type="text" name="name" id="name" required><br><br>

    <label for="password">Password:</label><br>
    <input type="text" name="password" id="password" required><br><br>

    <button type="submit" class="btn btn-primary">Add Contact</button>
</form>