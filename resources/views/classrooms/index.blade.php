<h1>Data Classroom</h1>
<a href="{{ route('classrooms.create') }}">Tambah</a>

<table border="1">
<tr>
    <th>Nama</th>
    <th>Level</th>
    <th>Aksi</th>
</tr>

@foreach($classrooms as $c)
<tr>
    <td>{{ $c->name }}</td>
    <td>{{ $c->level }}</td>
    <td>
        <a href="{{ route('classrooms.edit', $c->id) }}">Edit</a>
        <form action="{{ route('classrooms.destroy', $c->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    </td>
</tr>
@endforeach
</table>
