<?php 
  session_start(); 
  if (!isset($_SESSION['userType'])) {
  	$_SESSION['msg'] = "You must log in first";
  	header('location: login.php');
  }
  if (isset($_GET['logout'])) {
  	session_destroy();
	unset($_SESSION['userType']);
  	header("location: login.php");
  }

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin</title>
    <link rel="stylesheet" type="text/css" href="index.css">     
</head>
<body>
	<div>
		<nav class="navbar">
		<div class="navdiv">
			<div class="logo"><a href="#">JV'S CAFE</a> </div>
			<ul>
				<li><a href="addproduct.php">ADD PRODUCT</a></li>
				<li><a href="viewproduct.php">VIEW PRODUCT</a></li>
				<li><a href="admin.php?logout='1'">LOGOUT</a></li>
			</ul>
		</div>
	</nav>
	</div>
</body>
</html>