<x-layout>
    <h1>New Product</h1>

    <x-errors></x-errors>

    <form action="{{ route('products.store') }}" method="post">
        <x-products.form></x-products.form>
    </form><br>
    <a href="{{ route('product.index') }}"><button>Back</button></a>

</x-layout>
