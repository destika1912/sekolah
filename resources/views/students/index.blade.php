<h1>Data Student</h1>
<a href="{{ route('students.create') }}">Tambah</a>

<table border="1">
<tr>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Gender</th>
    <th>Aksi</th>
</tr>

@foreach($students as $s)
<tr>
    <td>{{ $s->name }}</td>
    <td>{{ $s->classroom->name }}</td>
    <td>{{ $s->gender }}</td>
    <td>
        <a href="{{ route('students.edit', $s->id) }}">Edit</a>
        <form action="{{ route('students.destroy', $s->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    </td>
</tr>
@endforeach
</table>
