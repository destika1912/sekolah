<h1>Tambah Student</h1>

<form action="{{ route('students.store') }}" method="POST">
@csrf
Nama: <input type="text" name="name"><br>

Kelas:
<select name="classroom_id">
@foreach($classrooms as $c)
<option value="{{ $c->id }}">{{ $c->name }}</option>
@endforeach
</select>
<br>

Gender:
<select name="gender">
<option value="L">L</option>
<option value="P">P</option>
</select>
<br>

<button type="submit">Simpan</button>
</form>
