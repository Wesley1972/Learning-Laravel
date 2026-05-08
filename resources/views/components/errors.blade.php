@if ($errors->any())
    @foreach ($errors->all() as $error)
        <li style="color:rgb(255, 116, 116)">{{ $error }}</li>
    @endforeach
@endif <br>
