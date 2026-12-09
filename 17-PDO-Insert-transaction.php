<?php
$servername = "mysql";
$username = "martin";
$password = "abc123.";
$dbname = "world";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->exec("set names utf8");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   
    //process
    $conn->beginTransaction();    
        $sql = "INSERT INTO city (Name, CountryCode, Population) VALUES ('Escornabois', 'ESP', 30)";
        $conn->exec($sql);

        $sql = "INSERT INTO city (Name, CountryCode, Population) VALUES ('NoCity', 'PRT', 22)"; //change between ESP and XXX to force the error
        $conn->exec($sql);
        $conn->rollBack();
    $conn->commit();

    
    echo "<br>Records inserted ??";    
    }
catch(PDOException $e)
    {
    echo $sql . "<br>" . $e->getMessage();
    }

$conn = null;
?>