<?php 
  session_start();
  error_reporting(0);
  if (!isset($_SESSION['jvscafe']) && !isset($_SESSION['userId'])) {
  	$_SESSION['msg'] = "You must log in first";
  	header('location: login.php');
  }
  if (isset($_GET['logout'])) {
  	session_destroy();
	unset($_SESSION['jvscafe']);
	unset($_SESSION['itemincart']);
	unset($_SESSION['incart']);
	$_POST['addtocart']=false;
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
<link rel="stylesheet" type="text/css" href="style.css"> 	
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
	</div><br><br>
	<div>
		<table class="myorders center" align="center">
		<tr class="org">
			<td>Transaction Number</td>
			<td>Details</td>
			<td>Quantity</td>
			<td>Price</td>
			<td>Total</td>
		</tr>
		<tr>
		<?php
			
			$userId = $_SESSION['userId'];
			$db = mysqli_connect('localhost', 'root', '', 'jvsCafe');
			if ($db->connect_error) {
    					die("Connection failed: " . $db->connect_error);
  			}
			
			$getTrancId = "SELECT distinct orderNumber FROM orders where userId = $userId";
			
			if ($result = $db->query($getTrancId)){
				
				while ($row = $result->fetch_assoc()) {
					
					$orderNumber = $row['orderNumber'];
					
					
					echo "<tr><td>";
					echo $orderNumber;
					echo "</td>";
					$getOrderDetails = "SELECT * FROM orders where orderNumber = '$orderNumber' AND userId = $userId";
					
					if ($result2 = $db->query($getOrderDetails)){
						echo "<td>";
						while ($row2 = $result2->fetch_assoc()) {
							$pname = $row2['productName'];
							$quantity = $row2['productQuantity'];
							$price = $row2['productPrice'];
							echo $pname."<br>";
						}
						echo "</td>";
					}
					if ($result3 = $db->query($getOrderDetails)){
						echo "<td>";
						while ($row2 = $result3->fetch_assoc()) {
							$quantity = $row2['productQuantity'];
							echo $quantity."<br>";
						}
						echo "</td>";
					}
					if ($result3 = $db->query($getOrderDetails)){
						echo "<td>";
						while ($row2 = $result3->fetch_assoc()) {
							$quantity = $row2['productQuantity'];
							$price = $row2['productPrice'];
							$total = $total + ($price * $quantity);
							echo $price."<br>";
						}
						echo "</td>";
					}
					echo "<td>".$total."</td>";
					echo "</tr>";
					$total = 0;
				}
			}else{
				echo "No order placed yet";
			}
			
		?>
		
		</tr>
		</table>
	</div>
</body>
</html>