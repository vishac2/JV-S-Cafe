<?php 
  session_start();
  error_reporting(0); 
  function generateRandomString($length) {
   $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
   $randomString = substr(str_shuffle($characters), 0, $length);

   return $randomString;
  }
  if (!isset($_SESSION['jvscafe']) && !isset($_SESSION['incart']) && !isset($_SESSION['itemincart'])) {
  	$_SESSION['msg'] = "You must log in first";
  	header('location: login.php');
  }
  if (isset($_GET['logout'])) {
  	session_destroy();
	unset($_SESSION['jvscafe']);
	unset($_SESSION['itemincart']);
	unset($_SESSION['incart']);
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
	<table class="myorders center">
		<tr class="org">
			<td>Sr. No.</td>
			<td>Items</td>
			<td>Price</td>
			<td>Quantity</td>
		</tr>
		<?php
			
			if($_SESSION['itemincart']!=0){
				
			for($i=1;$i<=$_SESSION['itemincart'];$i++){
				echo "<tr>";
				echo "<td>".$i."</td>";
				echo "<td>".$_SESSION['incart'][$i]['pname']."</td>";
				echo "<td>".$_SESSION['incart'][$i]['pprice']."</td>";
				echo "<td>".$_SESSION['incart'][$i]['quantity']."</td>";
				$subtotal = $subtotal + ($_SESSION['incart'][$i]['pprice'] * $_SESSION['incart'][$i]['quantity']);
				echo "</tr>";
			}
			echo "<tr><td colspan=2>Total Price - ".$subtotal."</td><td colspan=2><a class='org-btn' href='viewcart.php?buy=1'>PLACE ORDER</a></td></tr></table>";
			?>
			<?php
				if(isset($_GET['buy'])){
					$db = mysqli_connect('localhost', 'root', '', 'jvsCafe');
					$transactionId = generateRandomString(8);
					$userIdNumber = $_SESSION['userId'];
					$date = date('Y-m-d');
					
					
					for($j=1;$j<=$_SESSION['itemincart'];$j++){
						$pid = $_SESSION['incart'][$j]['pid'];
						$pname = $_SESSION['incart'][$j]['pname'];
						$quantity = $_SESSION['incart'][$j]['quantity'];
						$pprice = $_SESSION['incart'][$j]['pprice'];
						$total = $pprice * $quantity;
						$buy = "INSERT INTO orders VALUES ('','$transactionId','$userIdNumber','$pid','$pname','$quantity','$pprice','$total','$date')";
						if ($db->query($buy) === TRUE) {
							$orderPlaced = 1;
						 } else {
							echo "Error: " . $sqlquery . "<br>" . $db->error;
						  }
							
					}
					if($orderPlaced==1){
					?>
						<script>
						  alert("Order placed successfully !");
						</script>
						<?php
					}
					$orderPlaced = 0;					
					$_SESSION['itemincart'] = 0;
					mysqli_close($db);
				}
			}else{	
				echo "<tr><td colspan=4 align=center>Cart is empty</td></tr>";
			}
		?>
		
	</div>
</body>
</html>