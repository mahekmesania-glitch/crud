<h2>Form List</h2>

<a href="/forms/create">Add New</a>

<table border="1">

<tr>
<th>ID</th>
<th>Text</th>
<th>Email</th>
<th>Gender</th>
<th>Hobbies</th>
<th>Country</th>
<th>File</th>
<th>Action</th>
</tr>

@foreach($forms as $form)
<tr>

<td>{{ $form->id }}</td>
<td>{{ $form->text }}</td>
<td>{{ $form->email }}</td>
<td>{{ $form->gender }}</td>
<td>{{ $form->hobbies }}</td>
<td>{{ $form->country }}</td>

<td>
@if($form->file)
<a href="/uploads/{{ $form->file }}">View</a>
@endif
</td>

<td>

<div style="margin-bottom:5px;">
    <a href="/forms/{{ $form->id }}/edit">
        <button type="button">Edit</button>
    </a>
</div>

<div>
    <form action="/forms/{{ $form->id }}" method="POST">
        @csrf
        @method('DELETE')

        <button type="submit">Delete</button>
    </form>
</div>

</td>
</tr>

@endforeach

</table>