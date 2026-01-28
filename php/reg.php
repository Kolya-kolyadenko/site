<?php


$user="root";
$pass="";
$db="project";

$db= new mysqli('localhost',$user,$pass,$db);

$id = 12;
$login = $_POST["login"];
$password = $_POST["password"];
$email = $_POST["email"];




$result = $db->query("SELECT*FROM`users`");
$reg_true=true;
$max_id=10;
foreach($result as $row){
       if ($row['id']>$max_id) {
        $max_id=$row['id'];
       }
       if ($row['name']==$login) {
        $reg_true=false;
        echo "Такой логин уже зарегестрирован!";
        break;
       }
       if ($row['email']==$email) {
        $reg_true=false;
        echo "Такой email уже зарегестрирован!";
        break;
       }
}
if ($reg_true) {
    $max_id=$max_id+1;
    $db->query("INSERT INTO `users` VALUES ('$max_id','$login','$password','$email')");
    echo "Регистрация успешна";
}



?>