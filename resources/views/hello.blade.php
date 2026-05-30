<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Hello World</title>
    <style>
        body{
            margin: 0;
            padding: 0;
            background-color: wheat;
        }
        h1{
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Hello World</h1>
    <a href="{{ route('firstpost') }}">Check first post</a>
    <a href="{{ route('hello') }}">Home</a>
</body>
</html>