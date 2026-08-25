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

if (isset($_POST['add_product'])) {
$pname=$_POST['productName'];
$ptype=$_POST['productType'];
$pprice=$_POST['productPrice'];
$db = mysqli_connect('localhost', 'root', '', 'jvsCafe');

if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
  }


$sqlquery="INSERT INTO products VALUES ('','$pname','$ptype','$pprice')";
//$result = mysqli_query($db, $sqlquery);
//$user = mysqli_fetch_assoc($result);

if ($db->query($sqlquery) === TRUE) {
?>
	<script>
	  alert("Product added successfully !");
	</script>
<?php  } else {
    echo "Error: " . $sqlquery . "<br>" . $db->error;
  }
  mysqli_close($db);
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
	<div>
		<form method="post" action="addproduct.php">
			<div class="heading">
			<h3>Add Product</h3>
			</div>
			<div class="input-group">
  				<label>Product Name</label>
  				<input type="text" name="productName" >
  			</div>
			<div class="input-group">
  				<label>Type</label>
  				<select name="productType">
					<option value = "" selected> Select option </option> 
  					<option value="Food">Food</option>
  					<option value="Drinks">Drinks</option>
				</select>
  			</div>
			<div class="input-group">
  				<label>Price</label>
  				<input type="text" name="productPrice" >
  			</div>
			<div class="input-group">
  				<button type="submit" class="btn" name="add_product">ADD</button>
  			</div>
		</form>
	</div>
</body>
</html>