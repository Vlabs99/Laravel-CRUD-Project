
<!DOCTYPE html>
<html>
<head>
    <title>Pizza Details</title>
</head>
<body>

    <h2>Pizza Details</h2>

    <p><strong>ID:</strong> {{ $pizza->id }}</p>

    <p><strong>Name:</strong> {{ $pizza->name }}</p>

    <p><strong>Size:</strong> {{ $pizza->size }}</p>

    <p><strong>Price:</strong> {{ $pizza->price }}</p>

    <br>

    <a href="{{ route('pizzas.edit', $pizza->id) }}">Edit Pizza</a>

    <br><br>

    <a href="{{ route('pizzas.index') }}">Back to Pizza List</a>

</body>
</html>
