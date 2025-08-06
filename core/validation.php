<?php


function requiredInput($input)
{
if(empty($input))
{
    return true;
}
else{
    return false;
}
}

function minInput($input , $length)
{
if(strlen($input) < $length)
    return true;
else{
    return false;
}
}

function maxInput($input , $length)
{
if(strlen($input) > $length)
    return true;
else{
    return false;
}
}


function emailInput($email){
if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    return true;
}
else
{
    return false;
}
}


function same($value1 , $value2)
{
    if($value1 == $value2)
    {
        return true;
    }
    else{
        return false;
    }
}


?>