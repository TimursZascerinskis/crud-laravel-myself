<form action="/products" method="post">
    @csrf
    <input type="text" name="name" required>
    <input type="number" name="quantity"  required>
    
    <textarea name="description" ></textarea>
    
    <input type="submit" value="Submit">
    
    <a href="/products">Back to products</a>
</form>
