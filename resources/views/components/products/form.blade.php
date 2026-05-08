@csrf

<label for="name">Name:</label><br>
<input type="text" name="name" id="id" value="{{ old('name', $product->name ?? '') }}"><br><br>

<label for="description">Description:</label><br>
<textarea name="description" id="description" rows="5">{{ old('description', $product->description ?? '') }}</textarea><br>

<label for="simze">Size:</label><br>
<input type="number" name="size" id="size" value="{{ old('size', $product->size ?? '') }}"><br><br>

<button type="submit">Submit</button>
