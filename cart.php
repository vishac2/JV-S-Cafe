<?php 
  session_start();
  error_reporting(0);
  if (!isset($_SESSION['jvscafe']) && !isset($_SESSION['incart']) && !isset($_SESSION['itemincart'])) {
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
  //if(array_key_exists(isset($_SESSION['incart'])){
  if (isset($_POST['addtocart'])) {
  
	
	$_SESSION['itemincart'] = $_SESSION['itemincart'] + 1;
	$itemincart = $_SESSION['itemincart'];
	$_SESSION['incart'][$itemincart] = array();
	$pid=$_POST['pid'];
	$pname=$_POST['pname'];
	$ptype=$_POST['ptype'];
	$pprice=$_POST['pprice'];
	$quantity=$_POST['quantity'];
	$sizeofCart = sizeof($_SESSION['incart']);
	$found = 0;
	$subtotal = 0;
	if($sizeofCart!=0){
	for($j=1;$j<=$sizeofCart;$j++){
		if($_SESSION['incart'][$j]['pid']==$pid){
			$found = $j;
			break;
		}
	}
	echo $sizeofCart;
	}
	//$_SESSION['incart'][$itemincart] = ["pid" => $pid, "pname" => $pname, "ptype" => $ptype, "pprice" => $pprice, "quantity" => $quantity];
	//$key = array_key_exists($pid, $_SESSION['incart']);
	if ($found!=0) {
		$_SESSION['incart'][$found]['quantity'] += $quantity;
		$_SESSION['itemincart'] = $_SESSION['itemincart'] - 1;
		$itemincart = $_SESSION['itemincart'];
		
 	}else{
		
		$_SESSION['incart'][$itemincart] = ["pid" => $pid, "pname" => $pname, "ptype" => $ptype, "pprice" => $pprice, "quantity" => $quantity];
		
	}
	echo "<script>
alert('Added into cart !');
window.location.href='placeorder.php';
</script>";
  }
//}else{
  //echo "Cart is empty";
 //}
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
	</div>
	<div>
		<?php
			if($_SESSION['itemincart']!=0){
				$subtotal = 0;
			for($i=1;$i<=$_SESSION['itemincart'];$i++){
				echo "Item no - ".$i."<br>";
				echo "Product Name - ".$_SESSION['incart'][$i]['pname']."<br>";
				echo "Type - ".$_SESSION['incart'][$i]['ptype']."<br>";
				echo "Price - ".$_SESSION['incart'][$i]['pprice']."<br>";
				echo "Quanitity - ".$_SESSION['incart'][$i]['quantity']."<br><br>";
				$subtotal = $subtotal + ($_SESSION['incart'][$i]['pprice'] * $_SESSION['incart'][$i]['quantity']);
				//$_SESSION['itemincart'] = $_SESSION['itemincart'] + 1;
	
				//$_SESSION['itemincart'] = $itemincart;

			}
			echo "Total Price - ".$subtotal;
			}else{
				echo "Cart is empty";
			}
		?>
		
	</div>
</body>
</html>