<ul>
    @foreach ($products as $product)

    <li>
        <h1>{{ $product->name }}</h1>
        <p>Description: {{ $product->description }}</p> 
        <p>Quantity: {{ $product->quantity }}</p>
    </li>
@endforeach
<ul> 
    <a href = "/products/create"> Create new product</a>