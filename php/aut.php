<?php

$user="root";
$pass="";
$db="project";

$db= new mysqli('localhost',$user,$pass,$db);


$login = $_POST["login"];
$password = $_POST["password"];

$result = $db->query("SELECT*FROM`users`");
$log_true=false;
$user_id=0;
$pass_test="Пароль неверный";
foreach($result as $row){
       if ($row['name']==$login) {
        $log_true=true;
        $user_id=$row['id'];
        if($row['password']==$password){
            $pass_test="Авторизация успешна";
        }
        break;
       }
}
if ($log_true) {
    // echo "Такой логин есть его ID ", $user_id;
    echo $pass_test;
}else{
    echo "Пользователь не найден!";
}



?>