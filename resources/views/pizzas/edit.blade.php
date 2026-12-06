
<h2>Update Pizza</h2>

@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('pizzas.update', $pizza->id) }}" method="POST">
    @csrf
    @method('PUT')

    Name:
    <input type="text" name="name" value="{{ old('name', $pizza->name) }}">
    <br><br>

    Size:
    <input type="text" name="size" value="{{ old('size', $pizza->size) }}">
    <br><br>

    Price:
    <input type="number" name="price" step="0.01" min="0" value="{{ old('price', $pizza->price) }}">
    <br><br>

    <button type="submit">Update Pizza</button>
</form>

<br>

<a href="{{ route('pizzas.index') }}">Back</a>
