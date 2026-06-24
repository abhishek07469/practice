```php
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#667eea,#764ba2);
        }

        .container{
            width:420px;
            background:#fff;
            padding:40px;
            border-radius:25px;
            box-shadow:0 15px 35px rgba(0,0,0,.2);
        }

        h1{
            text-align:center;
            color:#512da8;
            margin-bottom:10px;
        }

        p{
            text-align:center;
            color:#666;
            margin-bottom:20px;
        }

        input{
            width:100%;
            padding:14px;
            margin:10px 0;
            border:none;
            border-radius:12px;
            background:#f5f5f5;
            font-size:14px;
        }

        input:focus{
            outline:none;
            border:2px solid #512da8;
            background:#fff;
        }

        button{
            width:100%;
            padding:14px;
            border:none;
            border-radius:12px;
            background:#512da8;
            color:#fff;
            font-size:15px;
            font-weight:600;
            cursor:pointer;
        }

        button:hover{
            background:#3d2182;
        }

        .link{
            text-align:center;
            margin-top:20px;
        }

        .link a{
            text-decoration:none;
            color:#512da8;
            font-weight:600;
        }

        .msg{
            text-align:center;
            margin-top:15px;
            font-weight:600;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Welcome Back</h1>
    <p>Login To Your Account</p>

    <form action="" method="POST">

        <input type="email" name="email" placeholder="Enter Email" required>

        <input type="password" name="password" placeholder="Enter Password" required>

        <button type="submit">Login</button>

    </form>

    <div class="link">
        <a href="register.php">Create New Account</a>
    </div>

    <?php

    $conn = new mysqli("localhost","root","root","practice");

    if($conn->connect_error){
        die("Connection Failed : ".$conn->connect_error);
    }

    if($_SERVER["REQUEST_METHOD"]=="POST"){

        $email = $_POST['email'];
        $password = $_POST['password'];

        $sql = "SELECT * FROM register
                WHERE email='$email'
                AND password='$password'";

        $result = $conn->query($sql);

        if($result->num_rows > 0){

            echo "<div class='msg' style='color:green;'>
                    Login Successful
                  </div>";

        }else{

            echo "<div class='msg' style='color:red;'>
                    Invalid Email or Password
                  </div>";
        }
    }

    $conn->close();

    ?>

</div>

</body>
</html>
```
