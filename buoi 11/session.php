<?php
//1.session
session_start();
$_SESSION['Name']="user";

echo "Session Name:". $_SESSION['Name'];

//2>cookie
$cookieName ="user";
$cookieValue = "NgocAnh";

setcookie($cookieName,$cookieValue,time()+86400,"/");
if (isset($_COOKIE[$cookieName])){
    echo "cookie da ton tai";

}
else{
    echo "cookie chua duoc thiet lap";
}


?>