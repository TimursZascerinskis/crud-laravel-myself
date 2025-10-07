<h1>{{ $product->name }}</h1>
<p>Quantity: {{ $product->quantity }}</p>
<p>Description: {{ $product->description }}</p>

<a href="{{ route('products.index') }}">Back to Products List</a>