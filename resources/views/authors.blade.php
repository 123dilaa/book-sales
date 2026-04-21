<h2>Data Author</h2>
<table border="1">
<tr><th>ID</th><th>Nama</th><th>Negara</th></tr>

@foreach($authors as $a)
<tr>
<td>{{ $a['id'] }}</td>
<td>{{ $a['name'] }}</td>
<td>{{ $a['country'] }}</td>
</tr>
@endforeach

</table>

<a href="/">Ke Genre</a>