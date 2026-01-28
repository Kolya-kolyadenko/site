<?php

$user="root";
$pass="";
$db="web";

$db= new mysqli('localhost',$user,$pass,$db);

$result = $db->query("SELECT*FROM`users`");

foreach($result as $row){
        echo 'id = ' . $row['id'] . '<br>';
        echo 'name = ' . $row['name'] . '<br>';
        echo 'surname = ' . $row['surname'] . '<br>';
        echo 'age = ' . $row['age'] . '<br>';
        echo "<br>";
    }
    echo "<br><br>end<br><br>";



?>