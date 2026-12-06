<h2>Add Pizza</h2>

<form action="{{ route('pizzas.store') }}" method="POST">
    @csrf

    Name:
    <input type="text" name="name" required>
    <br><br>

    Size:
    <input type="text" name="size" required>
    <br><br>

    Price:
    <input type="text" name="price" required>
    <br><br>

    <button type="submit">Save Pizza</button>
</form>

<br>

<a href="{{ route('pizzas.index') }}">Back</a>