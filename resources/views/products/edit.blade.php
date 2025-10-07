<form action="/products/{{ $SingleProduct->id }}/update" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="name" value = "{{ $SingleProduct->name }}">
    <input type="number" name="quantity"  value = "{{ $SingleProduct->quantity }}">
    
    <textarea name="description" value = "{{ $SingleProduct->description }}" ></textarea>
    
    <input type="submit" value="Submit">
    
    <a href="/products">Back to products</a>
</form>
