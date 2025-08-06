<?php

session_start();

include '../core/request.php';
include '../core/validation.php';
include '../core/sessions.php';
$errors = [];


if(postMethod())
{

    foreach($_POST as $key => $value)
    {
        $$key = reciveInput($value);
        // echo "<pre>";
        // echo $key . " : " ;
        // print_r($$key);
    }

    if(requiredInput($name))
{
    $errors[] = "name required";
}
elseif(minInput($name,3))
{
        $errors[] = "name must be greater than 3 chars";
}
elseif(maxInput($name,20))
{
        $errors[] = "name must be less than 20 chars";
}


if(requiredInput($email))
{
    $errors[] = "email required";
}
elseif(emailInput($email))
{
    $errors[] = "please type a valid email";
}


    if(requiredInput($password))
{
    $errors[] = "password required";
}
elseif(minInput($password,6))
{
        $errors[] = "password must be greater than 6 chars";
}
elseif(maxInput($name,30))
{
        $errors[] = "password must be less than 30 chars";
}

    if(requiredInput($confirmPassword))
{
    $errors[] = "confirm Password required";
}  
elseif(!same($password , $confirmPassword))
{
    $errors[] = "confirm Password not the same password";

}


if(empty($errors))
{

    $_SESSION['user']=[
        'name' => $name,
        'email' => $email
    ];
    // sessionStore('user',$user);
    header("location:../profile.php");
}
else{
    sessionStore("errors",$errors);
    header("location:../sign_up.php");}


}
else{
    sessionStore("errors",$errors);
    echo "method not allowed";
}


function reciveInput($value)
{
    return trim(htmlentities(htmlspecialchars($value))) ;
}



