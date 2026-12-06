
<h2>Add Pizza</h2>

@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('pizzas.store') }}" method="POST">
    @csrf

    Name:
    <input type="text" name="name" value="{{ old('name') }}">
    <br><br>

    Size:
    <input type="text" name="size" value="{{ old('size') }}">
    <br><br>

    Price:
    <input type="number" name="price" step="0.01" min="0" value="{{ old('price') }}">
    <br><br>

    <button type="submit">Save Pizza</button>
</form>

<br>

<a href="{{ route('pizzas.index') }}">Back</a>
