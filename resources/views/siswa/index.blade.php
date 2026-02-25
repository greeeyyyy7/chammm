<h2>Data Siswa</h2>
<a href="/siswa/create">Tambah Data</a>

<table border="1">
<tr>
    <th>Nama</th>
    <th>Umur</th>
    <th>Nilai</th>
    <th>Aksi</th>
</tr>

@foreach($data as $s)
<tr>
    <td>{{ $s->nama }}</td>
    <td>{{ $s->umur }}</td>
    <td>{{ $s->nilai }}</td>
    <td>
        <a href="/siswa/{{ $s->id }}/edit">Edit</a>
        <form action="/siswa/{{ $s->id }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </td>
</tr>
@endforeach
</table>