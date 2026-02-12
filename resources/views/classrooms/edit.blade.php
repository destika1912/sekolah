<h1>Edit Classroom</h1>

<form action="{{ route('classrooms.update', $classroom->id) }}" method="POST">
@csrf
@method('PUT')
Nama: <input type="text" name="name" value="{{ $classroom->name }}"><br>
Level: <input type="text" name="level" value="{{ $classroom->level }}"><br>
<button type="submit">Update</button>
</form>
