<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Product: {{ $product }}</h1>

    @if($isOnSale)
        <p style="color: green;">This product is on SALE!</p>
    @else
        <p style="color: red;">This product is not currently on sale.</p>
    @endif

</body>
</html>