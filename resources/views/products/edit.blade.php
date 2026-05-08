<x-layout>
    <h1>Edit Product</h1>

    <x-errors></x-errors>

    <form action="{{ route('products.update', $product) }}" method="post">
        @method('PATCH');
        <x-products.form :product='$product'></x-products.form>
    </form><br>
    <a href="{{ route('products.show', $product) }}"><button>Back</button></a>
</x-layout>