```php
<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap');

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Montserrat',sans-serif;
        }

        body{
            background:linear-gradient(to right,#e2e2e2,#c9d6ff);
            display:flex;
            justify-content:center;
            align-items:center;
            min-height:100vh;
        }

        .container{
            width:400px;
            background:#fff;
            padding:40px;
            border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.25);
        }

        h1{
            text-align:center;
            color:#512da8;
            margin-bottom:10px;
        }

        .subtitle{
            text-align:center;
            color:#666;
            font-size:14px;
            margin-bottom:20px;
        }

        form{
            display:flex;
            flex-direction:column;
        }

        input{
            width:100%;
            padding:12px 15px;
            margin:8px 0;
            border:none;
            border-radius:8px;
            background:#f2f2f2;
            font-size:14px;
            outline:none;
        }

        button{
            width:100%;
            padding:12px;
            margin-top:15px;
            border:none;
            border-radius:8px;
            background:#512da8;
            color:white;
            font-size:14px;
            font-weight:600;
            cursor:pointer;
        }

        button:hover{
            background:#3f228a;
        }

        .login-link{
            text-align:center;
            margin-top:15px;
            font-size:14px;
        }

        .login-link a{
            text-decoration:none;
            color:#512da8;
            font-weight:600;
        }

        .message{
            text-align:center;
            margin-top:15px;
            color:green;
            font-weight:600;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Create Account</h1>
    <p class="subtitle">Use your email for registration</p>

    <form action="" method="POST">

        <input type="text" name="name" placeholder="Enter Name" required>

        <input type="email" name="email" placeholder="Enter Email" required>

        <input type="password" name="password" placeholder="Enter Password" required>

        <button type="submit">Register</button>

    </form>

    <div class="login-link">
        Already have an account?
        <a href="login.php">Login</a>
    </div>

    <?php

    $conn = new mysqli("localhost","root","root","practice");

    if($conn->connect_error){
        die("Connection Failed : ".$conn->connect_error);
    }

    if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $sql = "INSERT INTO register(name,email,password)
                VALUES('$name','$email','$password')";

        if($conn->query($sql) === TRUE){
            echo "<p class='message'>Registration Successful</p>";

            echo "<script>
                    setTimeout(function(){
                        window.location.href='login.php';
                    },1000);
                  </script>";
        }
        else{
            echo "<p style='color:red;text-align:center;'>".$conn->error."</p>";
        }
    }

    $conn->close();

    ?>

</div>

</body>
</html>
```
