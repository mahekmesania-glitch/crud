<h2>Add Form</h2>

<form action="/forms" method="POST" enctype="multipart/form-data">

@csrf

Text:
<input type="text" name="text"><br><br>

Email:
<input type="email" name="email"><br><br>

Gender:
<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Female"> Female
<br><br>

Hobbies:
<input type="checkbox" name="hobbies[]" value="Sports"> Sports
<input type="checkbox" name="hobbies[]" value="Music"> Music
<input type="checkbox" name="hobbies[]" value="Reading"> Reading
<br><br>

Country:
<select name="country">
<option value="India">India</option>
<option value="USA">USA</option>
<option value="UK">UK</option>
</select>

<br><br>

File:
<input type="file" name="file">

<br><br>

<button type="submit">Save</button>

</form>