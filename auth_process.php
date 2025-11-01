<?php
session_start();
require_once('db_connection.php');

if (isset($_POST['register_btn'])) {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    try {
        $stmt=$pdo->prepare("select email from users where email=:email");
        $stmt->execute(['email'=>$email]);
        $existingUser=$stmt->fetch(PDO::FETCH_ASSOC);
        if ($existingUser) {
            $_SESSION['alerts'][]=[
                'type'=>'error',
                'message'=>'Email is already registered'
            ];
            $_SESSION['active_form']='register';
        } else {
            $hashedPassword=password_hash($password,PASSWORD_DEFAULT);
            $stmt=$pdo->prepare("insert into users (name,email,password) values (:name,:email,:password)");
            $stmt->execute(
            ['name'=>$name,
            'email'=>$email,
            'password'=>$hashedPassword]);
            $_SESSION['alerts'][]=[
            'type'=>'success',
            'message'=>'Registeration success'
            ];
            $_SESSION['active_form']='login';
        }
        header('location:index.php');
        exit();
    } catch (PDOException $error) {
        error_log('Database error '. $error->getMessage());
        $_SESSION['alerts'][]=[
            'type'=>'error',
            'message'=>'An internal error occurred. Please try again later.'
            ];
        header('location:index.php');
        exit();
    }
}
if (isset($_POST['login_btn'])) {
    $email=$_POST['email'];
    $password=$_POST['password'];
    try {
        $stmt=$pdo->prepare("select * from users where email= :email");
        $stmt->execute(['email'=>$email]);
        $user=$stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password,$user['password'])) {
            $_SESSION['name']=$user['name'];
            $_SESSION['alerts'][]=[
            'type'=>'success',
            'message'=>'Login success'
            ];
        }
        else {
            $_SESSION['alerts'][]=[
            'type'=>'error',
            'message'=>'Incorrect email or password.'
            ];
            $_SESSION['active_form']='login';
        }
        header('location:index.php');
        exit();
    } catch (PDOException $error) {
        error_log('Database error '. $error->getMessage());
        $_SESSION['alerts'][]=[
            'type'=>'error',
            'message'=>'An internal error occurred. Please try again later.'
            ];
        header('location:index.php');
        exit();
    }
}
?>