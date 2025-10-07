<ul>
    @foreach ($products as $product)

    <li>
        <h1>{{ $product->name }}</h1>
        <p>Description: {{ $product->description }}</p> 
        <p>Quantity: {{ $product->quantity }}</p>
        <a href = "/products/{{ $product->id }}/show">
            <button>Show</button>
        </a>
        <a href = "/products/{{ $product->id }}/edit">
            <button>Edit</button>
        </a>
        <form action = "/products/{{ $product->id }}/delete" method="post">
            @csrf
            @method('DELETE')
            <input type="submit" value="Delete">
        </form>
    </li>
@endforeach
<ul> 
    <a href = "/products/create"> Create new product</a>