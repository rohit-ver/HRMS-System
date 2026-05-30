<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oops!</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#667eea,#764ba2);
            font-family:Arial, sans-serif;
        }

        .card{
            background:white;
            padding:50px;
            border-radius:20px;
            text-align:center;
            width:400px;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
        }

        .emoji{
            font-size:80px;
            margin-bottom:20px;
        }

        h1{
            font-size:40px;
            color:#333;
            margin-bottom:10px;
        }

        p{
            color:#666;
            margin-bottom:30px;
            line-height:1.6;
        }

        a{
            display:inline-block;
            text-decoration:none;
            background:#667eea;
            color:white;
            padding:12px 25px;
            border-radius:10px;
            transition:0.3s;
            font-weight:bold;
        }

        a:hover{
            background:#5a67d8;
            transform:scale(1.05);
        }

    </style>

</head>

<body>

    <div class="card">

        <div class="emoji">😕</div>

        <h1>Oops!</h1>

        <p>
            The page you are trying to visit is not available
            or may have been moved.
        </p>

        <a href="/">Back to Home</a>

    </div>

</body>

</html>