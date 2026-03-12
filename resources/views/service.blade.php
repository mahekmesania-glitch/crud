<h2>Service Form</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<form method="POST" action="/service">
    @csrf

    <!-- Name Field -->
    <div>
        <input type="text" name="name" placeholder="Enter Name" required>
    </div>
    <br>

    <!-- Password Field -->
    <div>
        <input type="password" name="password" placeholder="Enter Password" id="password" required>
        <input type="checkbox" id="showPassword"> Show Password
    </div>
    <br>

    <!-- Submit Button -->
    <button type="submit">Submit</button>
</form>

<!-- Script to toggle password visibility -->
<script>
    const password = document.getElementById('password');
    const toggle = document.getElementById('showPassword');

    toggle.addEventListener('change', function() {
        if(this.checked){
            password.type = 'text';
        } else {
            password.type = 'password';
        }
    });
</script>