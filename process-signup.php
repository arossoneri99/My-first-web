<?php
if (empty($_POST["Username"])){
    die("username is required");
}
if ( ! filter_var($_POST["Email"])){
    die("vaild email is required");

}
if( strlen($_POST["password"])<8){
    die("password must be at least 8 characters");
}
if(! preg_match("/[a-z]/i", $_POST["password"])){
    die("password must contain at least one lettetr");

}
if (! preg_match("/[0-9]/i", $_POST["password"])){
    die("password must contain at least one number");
}
$password_hash=password_hash($_POST["password"], PASSWORD_DEFAULT);

$mysqli = require __DIR__ . "/database.php";

$sql = "INSERT INTO users (username, email, password_hash)
VALUES (?,?,?)";

$stmt = $mysqli ->stmt_init();

if(!$stmt-> prepare($sql)){
    die("SQL error:" . $mysqli->error);
}

$stmt->bind_param("sss",
$_POST["Username"],
$_POST["Email"],
$password_hash);

if($stmt->execute()){
    header("Location: signupsuc.html");
} else {
    if($mysqli->error===1062){
        die("email already taken");

    }else{
    die($mysqli->error . "  " . $mysqli->error);
    }
}

?>