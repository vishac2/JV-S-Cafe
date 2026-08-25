<?php

if (isset($_POST['reg_user'])) {
$uname=$_POST['uname'];
$fname=$_POST['fname'];
$lname=$_POST['lname'];
$email=$_POST['email'];
$mobno=$_POST['mobno'];
$password=$_POST['password'];
$db = mysqli_connect('localhost', 'root', '', 'jvsCafe');

if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
  }else{
    echo "Connection Successful<br>";
  }

$sqlquery="INSERT INTO useraccount VALUES ('','$uname','$password','$email','$fname','$lname','$mobno','User','1')";
//$result = mysqli_query($db, $sqlquery);
//$user = mysqli_fetch_assoc($result);

if ($db->query($sqlquery) === TRUE) {
    echo "New record created successfully";
  } else {
    echo "Error: " . $sqlquery . "<br>" . $db->error;
  }

}

?>
