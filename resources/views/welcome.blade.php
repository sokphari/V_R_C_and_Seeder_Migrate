<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Welcome to my webstie</h1>
    @foreach ($allProducts as $value)
    <ul>
            <li>{{ $value['id'] }}</li>
            <li>{{ $value['name'] }} </li>
            <li>${{ $value['price'] }}</li> 
        </ul>
    @endforeach
</body>
</html>