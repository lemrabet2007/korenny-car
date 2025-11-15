<?php
session_start();

// تحميل بيانات الأدمين
$admin = json_decode(file_get_contents("data/admin.json"), true);

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == $admin['username'] && $password == $admin['password']){
        $_SESSION['admin'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Wrong username or password";
    }
}

<!DOCTYPE html>
<html>
<body>

<h2>Admin Login</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Username"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>
    <button name="login">Login</button>
</form>

 if(isset($error)) echo $error; 
 
</body>
</html>
