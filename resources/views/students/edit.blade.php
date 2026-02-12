<h1>Edit Student</h1>

<form action="{{ route('students.update', $student->id) }}" method="POST">
@csrf
@method('PUT')

Nama: <input type="text" name="name" value="{{ $student->name }}"><br>

Kelas:
<select name="classroom_id">
@foreach($classrooms as $c)
<option value="{{ $c->id }}" {{ $student->classroom_id == $c->id ? 'selected' : '' }}>
{{ $c->name }}
</option>
@endforeach
</select>
<br>

Gender:
<select name="gender">
<option value="L" {{ $student->gender == 'L' ? 'selected' : '' }}>L</option>
<option value="P" {{ $student->gender == 'P' ? 'selected' : '' }}>P</option>
</select>
<br>

<button type="submit">Update</button>
</form>
