<h2>Update Pizza</h2>

<form action="{{ route('pizzas.update', $pizza->id) }}" method="POST">
    @csrf
    @method('PUT')

    Name:
    <input type="text" name="name" value="{{ $pizza->name }}" required>
    <br><br>

    Size:
    <input type="text" name="size" value="{{ $pizza->size }}" required>
    <br><br>

    Price:
    <input type="text" name="price" value="{{ $pizza->price }}" required>
    <br><br>

    <button type="submit">Update Pizza</button>
</form>

<br>

<a href="{{ route('pizzas.index') }}">Back</a>