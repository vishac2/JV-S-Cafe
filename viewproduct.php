<?php 
  session_start(); 
  if (!isset($_SESSION['userType'])) {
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
				<li><a href="addproduct.php">ADD PRODUCT</a></li>
				<li><a href="viewproduct.php">VIEW PRODUCT</a></li>
				<li><a href="admin.php?logout='1'">LOGOUT</a></li>
			</ul>
		</div>
	</nav>
	</div><br><br>
	<div>
		<table class="myorders center">
			<tr class="org">
				<th>Product Name</th>
				<th>Type</th>
				<th>Price</th>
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
        				$productName = $row["productName"];
        				$productType = $row["productType"];
        				$productPrice = $row["productPrice"];
					echo "<tr>";
					echo "<td>".$productName."</td>";
					echo "<td>".$productType."</td>";
					echo "<td>".$productPrice."</td>";
					echo "</tr>";
		
    				}

    				/* free result set */
    				$result->free();
				mysqli_close($db);
}
			?>
		</table>
	</div>
</body>
</html>