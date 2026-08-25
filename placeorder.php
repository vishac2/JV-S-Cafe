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
				<li><a href="myorders.php">My orders</a></li>
				<li><a href="user.php?logout='1'">LOGOUT</a></li>
			</ul>
		</div>
	</nav>
	</div>
	
<div align="center">
<h2>Place your Order</h2>
</div><br>
<div align="center">
  	<table border="1" width="1000">
			<tr>
				<th>Product Name</th>
				<th>Type</th>
				<th>Price</th>
				<th>Quantity</th>
				<th></th>
			</tr>
			<?php
				$db = mysqli_connect('localhost', 'root', '', 'jvsCafe');
				if ($db->connect_error) {
    					die("Connection failed: " . $db->connect_error);
  				}
				$sqlquery="SELECT * FROM products";
				//$user = mysqli_fetch_assoc($result);
				if ($result = $db->query($sqlquery)) {

    				/* fetch associative array */
    				while ($row = $result->fetch_assoc()) {
						$productId = $row["id"];
        				$productName = $row["productName"];
        				$productType = $row["productType"];
        				$productPrice = $row["productPrice"];
					echo "<tr>";
					echo "<td>".$productName."</td>";
					echo "<td>".$productType."</td>";
					echo "<td>".$productPrice."</td>";
					echo "<td><form method='post' action='cart.php'><input type='hidden' name='pid' value='".$productId."'/><input type='hidden' name='pname' value='".$productName."'/><input type='hidden' name='ptype' value='".$productType."'/><input type='hidden' name='pprice' value='".$productPrice."'/><input type='number' name='quantity'/></td>";
					echo "<td><button type='submit' name='addtocart'>Add to Cart</button></form></td>";
					echo "</tr>";
		
    				}
				isset($_SESSION['incart']);

    				/* free result set */
    				$result->free();
				mysqli_close($db);
				}
			?>
		</table>
</div>

</body>
</html>