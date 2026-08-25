<?php 
  session_start(); 
	
  if (!isset($_SESSION['jvscafe']) && !isset($_SESSION['incart']) && !isset($_SESSION['itemincart'])) {
  	$_SESSION['msg'] = "You must log in first";
  	header('location: login.php');
  }
  if (isset($_GET['logout'])) {
  	session_destroy();
  	unset($_SESSION['jvscafe']);
	  unset($_SESSION['incart']);
	  unset($_SESSION['itemincart']);
  	header("location: login.php");
  }
?>
<!DOCTYPE html>
<html>
<head>
	<title>Home</title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<link rel="stylesheet" type="text/css" href="index.css">     
</head>
<body>
	<div>
		<nav class="navbar">
		<div class="navdiv">
			<div class="logo"><a href="#">JV'S CAFE</a> </div>
			<ul>
				<li><a href="placeorder.php">Place Order</a></li>
				<li><a href="viewcart.php">Cart</a></li>
				<li><a href="myorders.php">My Orders</a></li>
				<li><a href="user.php?logout='1'">LOGOUT</a></li>
			</ul>
		</div>
	</nav>
	</div>
	

<div class="content">
  	<!-- notification message -->
  	<?php if (isset($_SESSION['success'])) : ?>
      <div class="error success" >
      	<h3>
          <?php 
          	echo $_SESSION['success']; 
          	unset($_SESSION['success']);
          ?>
      	</h3>
      </div>
  	<?php endif ?>

    <!-- logged in user information -->
    <?php  if (isset($_SESSION['jvscafe'])) : ?>
    <?php endif ?>
</div>

</body>
</html>