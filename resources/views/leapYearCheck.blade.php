<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h2>Check for leap year.</h2>

    <form action="{{ route('leap.check') }}" method="GET">
        <label for="">Enter year:</label><br>
        <input type="number" name="year" value="{{ request('year') }} required">
        <button type="submit">Check</button>
    </form>

    <hr>

    @if (request()->has('year'))
        @php
            $year = request('year');
            $isLeapYear = ($year % 4 == 0 && $year % 100 != 0) || $year % 400 == 0;
        @endphp

        <p>
            The year {{ $year }} is
            @if ($isLeapYear)
                a leap year.
            @else
                not a leap year.
            @endif
        </p>
    @endif

    <a href="{{ route('HubCenter') }}">Back to Hub</a>
</body>

</html>
