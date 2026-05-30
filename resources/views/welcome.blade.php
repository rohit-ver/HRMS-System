<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Document</title>
</head>
<body>
  <h1>Hello Users!</h1>
  <h2>Welcome To Laravel</h2>
  <a href="/hello/firstpost">Hello</a>

  <br><br>
  {{7 + 5}}

    <br><br>
  {{"Hello world"}}

  <br><br>
  {!! "<h1>Hii Rohit</h1>" !!}

  <br><br>
  @php
    $names = ['rohit', 'puneet', 'vijay', 'tanmay','akash', 'rahul'];
  @endphp
  @foreach ($names as $name )
    {{$name}} <br>
  @endforeach

  {{-- {{$name}} --}}
</html>