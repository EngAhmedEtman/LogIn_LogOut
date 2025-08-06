<?php

function sessionStore($key , $value)
{
    $_SESSION[$key] = $value ;
}




function sessionGet($key)
{
    if(isset($_SESSION[$key]))
    {
    return $_SESSION[$key];
}
else return $_SESSION= [];
}

function removeSession($key)
{
if(isset($_SESSION[$key]))
{
    unset($_SESSION[$key]);
}
}