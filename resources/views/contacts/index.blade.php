
<h2>All Contacts</h2>

<!-- Table of Contacts -->
<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Password</th>
    </tr>
@foreach($contacts as $contact)
<tr>
    <td>{{ $contact->id }}</td>
    <td>{{ $contact->name }}</td>
    <td>{{ $contact->password }}</td>
    <td>
        <a href="/contact/{{ $contact->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
        <form action="/contact/{{ $contact->id }}" method="POST" style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm"
                    onclick="return confirm('Are you sure you want to delete this contact?')">
                    Delete
                </button>
            </form>
    </td>
</tr>
@endforeach
</table>
