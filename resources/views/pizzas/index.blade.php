
<h2>Pizza List</h2>

@if (session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
@endif

<a href="{{ route('pizzas.create') }}">Add New Pizza</a>

<br><br>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Size</th>
            <th>Price</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($pizzas as $pizza)
            <tr>
                <td>{{ $pizza->id }}</td>
                <td>{{ $pizza->name }}</td>
                <td>{{ $pizza->size }}</td>
                <td>{{ $pizza->price }}</td>
                <td>
                    <a href="{{ route('pizzas.show', $pizza->id) }}">Show</a>

                    |

                    <a href="{{ route('pizzas.edit', $pizza->id) }}">Edit</a>

                    |

                    <form action="{{ route('pizzas.destroy', $pizza->id) }}"
                          method="POST"
                          style="display: inline;">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                onclick="return confirm('Are you sure you want to delete this pizza?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
