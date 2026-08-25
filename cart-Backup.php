<?php 
  session_start();
  error_reporting(0); 
  if (!isset($_SESSION['jvscafe'])) {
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
  //$products_in_cart = isset($_SESSION['incart']) ? $_SESSION['incart'] : array();
  //$products = array();
  //$subtotal = 0.00;

  if (isset($_POST['addtocart'])) {
  //if ($products_in_cart) {
	//$array_to_question_marks = implode(',', array_fill(0, count($products_in_cart), '?'));
	$_SESSION['itemincart'] = $_SESSION['itemincart'] + 1;
	$itemincart = $_SESSION['itemincart'];
	$_SESSION['incart'][$itemincart] = array();
	$pname=$_POST['pname'];
	$ptype=$_POST['ptype'];
	$pprice=$_POST['pprice'];
	$quantity=$_POST['quantity'];
	$_SESSION['incart'][$itemincart] = ["pname" => $pname, "ptype" => $ptype, "pprice" => $pprice, "quantity" => $quantity];
 	
?>
<script>alert('Added to cart  Items - <?php echo $itemincart; ?>');</script>
<?php
//header("location: placeorder.php");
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
				<li><a href="placeorder.php">Place Order</a></li>
				<li><a href="cart.php">Cart</a></li>
				<li><a href="myorders.php">My Orders</a></li>
				<li><a href="user.php?logout='1'">LOGOUT</a></li>
			</ul>
		</div>
	</nav>
	</div>
	<div>
		<?php
			if($_SESSION['itemincart']!=0){
			for($i=1;$i<=$_SESSION['itemincart'];$i++){
				echo "Item no - ".$i."<br>";
				echo "Product Name - ".$_SESSION['incart'][$i]['pname']."<br>";
				echo "Type - ".$_SESSION['incart'][$i]['ptype']."<br>";
				echo "Price - ".$_SESSION['incart'][$i]['pprice']."<br>";
				echo "Quanitity - ".$_SESSION['incart'][$i]['quantity']."<br><br>";
				$_SESSION['itemincart'] = $_SESSION['itemincart'] + 1;
	
				$_SESSION['itemincart'] = $itemincart;

			}
			}else{
				echo "Cart is empty";
			}
		?>
		
	</div>
</body>
</html>