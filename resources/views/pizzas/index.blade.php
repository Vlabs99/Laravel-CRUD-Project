<h2>Pizza List</h2>

<a href="{{ route('pizzas.create') }}">Add Pizza</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Size</th>
        <th>Price</th>
        <th>Action</th>
    </tr>

    @foreach($pizzas as $pizza)
    <tr>
        <td>{{ $pizza->id }}</td>
        <td>{{ $pizza->name }}</td>
        <td>{{ $pizza->size }}</td>
        <td>{{ $pizza->price }}</td>
        <td>
            <a href="{{ route('pizzas.edit', $pizza->id) }}">Edit</a>

            <form action="{{ route('pizzas.destroy', $pizza->id) }}" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>