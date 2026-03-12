
<h2>All Blogs</h2>

<!-- Table of Contacts -->
<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Password</th>
    </tr>
@foreach($blogs as $blog)
<tr>
    <td>{{ $blog->id }}</td>
    <td>{{ $blog->name }}</td>
    <td>{{ $blog->password }}</td>
</tr>
@endforeach
</table>
