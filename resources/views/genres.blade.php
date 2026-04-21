<h2>Data Genre</h2>
<table border="1">
<tr><th>ID</th><th>Nama</th><th>Deskripsi</th></tr>

@foreach($genres as $g)
<tr>
<td>{{ $g['id'] }}</td>
<td>{{ $g['name'] }}</td>
<td>{{ $g['description'] }}</td>
</tr>
@endforeach

</table>

<a href="/authors">Ke Author</a>