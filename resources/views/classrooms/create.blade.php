<h1>Tambah Classroom</h1>

<form action="{{ route('classrooms.store') }}" method="POST">
@csrf
Nama: <input type="text" name="name"><br>
Level: <input type="text" name="level"><br>
<button type="submit">Simpan</button>
</form>
