<?php


$user="root";
$pass="";
$db="web";

$db= new mysqli('localhost',$user,$pass,$db);

$id = (int)$_POST["id"];
$name = $_POST["name"];
$surname = $_POST["surname"];
$age = (int)$_POST["age"];

$db->query("INSERT INTO `users` VALUES ('$id','$name','$surname','$age')");

echo $id," ",$name," ",$surname," ",$age," Занесен";





// $user="root";
// $pass="";
// $db="web";

// $db= new mysqli('localhost',$user,$pass,$db);

// // Обращение к имеющийся базе
// $result = $db->query("SELECT*FROM`users`");

// $id = (int)$_POST["id"];
// $name = $_POST["name"];
// $surname = $_POST["surname"];
// $age = (int)$_POST["age"];

// echo $id,$name,$surname,$age,'<br><br>';

// //$db->query("INSERT INTO `users` VALUES (12,'Oleg','Vovkin',25)");
// // $db->query("INSERT INTO `users` VALUES ('$id','$name','$surname','$age')");

// foreach($result as $row){
//     echo 'id = ' . $row['id'] . '<br>';
//     echo 'name = ' . $row['name'] . '<br>';
//     echo 'surname = ' . $row['surname'] . '<br>';
//     echo 'age = ' . $row['age'] . '<br>';
//     echo "<br>";
// }
// echo "<br><br>end<br><br>";

// if($_POST['login'] == 'mouse' && $_POST['pass'] == 'cheese'){
//     echo 'Пароль верный';
//  }else{
//     echo 'Неправильный пароль!';
//  }



?>