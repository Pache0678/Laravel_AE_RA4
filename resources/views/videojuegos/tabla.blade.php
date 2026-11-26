le>
 <thead>
 <tr>
 <th>ID</th>
 <th>Nombre</th>
 <th>Plataforma</th>
 <th>Precio</th>
 </tr>
 </thead>
 <tbody>
 @foreach ($videojuegos as $videojuego)
 <tr>
 <td>{{ $videojuego['id'] }}</td>
 <td>
 <a href="{{ route('videojuegos.show', $videojuego['id']) }}">
 {{ $videojuego['nombre'] }}
 </a>
 </td>
 <td>{{ $videojuego['plataforma'] }}</td>
 <td>{{ number_format($videojuego['precio'], 2, ',', '.') }} €</td>
 </tr>
 @endforeach
 </tbody>
</table>
