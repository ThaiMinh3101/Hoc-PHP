<?php
function post($name) {
  return $_POST[$name] ?? '';
}
function login($email,$pwd)
{
    if($email=="admin@gmail.com" && $pwd=="123")
      return true;
    else
      return false;
}
?>