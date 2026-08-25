<?php
if (isset($_POST['login_user'])) {
	$uname=$_POST['uname'];
	$password=md5($_POST['password']);

	$db = mysqli_connect('localhost', 'root', '', 'jvsCafe');

	if ($db->connect_error) {
		die("Connection failed: " . $db->connect_error);
	}

	$sqlquery1="SELECT * FROM useraccount where uname='$uname' and password='$password'";
	$result2= $db->query($sqlquery1);
	$row = $result2->fetch_assoc();
	$userId = $row["id"];
	
	if ($row["userType"]=='Admin') {
		session_start();
		$_SESSION['userType']='Admin';
		header('Location: admin.php');
	}else if($row["userType"]=='User'){	

	$sqlquery="SELECT count(uname) FROM useraccount where uname='$uname' and password='$password'";
	$result1= $db->query($sqlquery);
	
		if (mysqli_num_rows($result1)==1) {
			session_start();
			$_SESSION['jvscafe']='logged in';
			$_SESSION['userId']=$userId;
			$_SESSION['incart']=array();
			if(!isset($_SESSION['itemincart'])){
				$_SESSION['itemincart'] = 0 ;
				
			}
			header('Location: user.php');
		}
	}else{
?>
	<script>alert('<?php echo "Invalid User !" ?>');</script>
<?php
}
}

?>

<html>
<header>
	<nav class="navbar">
		<div class="navdiv">
			<div class="logo"><a href="#">JV'S CAFE</a> </div>
			<ul>
				<li><a href="index.php">HOME</a></li>
				<li><a href="about.php">ABOUT</a></li>
				<li><a href="contact.php">CONTACT US </a></li>
                <li><a href="register.php">REGISTER</a></li>
				<li><a href="login.php">LOGIN</a></li>
				
			</ul>
		</div>
	</nav>
	</header>
</html>
<!DOCTYPE html>
<html>
<head>
  <title>JV's Cafe | Login</title>
  <link rel="stylesheet" type="text/css" href="style.css">
  <div class="head">
  	<h2>Login</h2>
	
  </div>
</head>
<body>
	 
  <form method="post" action="login.php"  class="org-bg">
  	<div class="input-group">
  		<label>Username</label>
  		<input type="text" name="uname" >
  	</div>
  	<div class="input-group">
  		<label>Password</label>
  		<input type="password" name="password">
  	</div>
  	<div class="input-group">
  		<button type="submit" class="btn" name="login_user">Login</button>
  	</div>
  	<p>
  		<a href="register.php">Sign up</a>
  	</p>
  </form><br><br><br>
</body>
</html>

<html>
    <body>
<footer>
        <div class="footer-content">
            <div class="footer-section about">
                <h3>About Us</h3>
                <p>Welcome to JV's Cafe, where delicious food meets cozy ambiance. Join us for a memorable dining experience!</p>
            </div>
            <div class="footer-section contact">
                <h3>Contact Us</h3>
                <ul>
                    <li><span><i class="fas fa-map-marker-alt"></i></span>15 Raghukul appt.,near Lakadganj Garden,Nagpur</li>
                    <li><span><i class="fas fa-phone"></i></span>9765509484</li>
                    <li><span><i class="fas fa-envelope"></i></span>jvs_cafe@gmail.com</li>
                </ul>
            </div>
            <html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
.fa {
  padding: 20px;
  font-size: 30px;
  width: 30px;
  text-align: center;
  text-decoration: none;
  margin: 5px 2px;
  border-radius: 50%;
}

.fa:hover {
    opacity: 0.7;
}

.fa-facebook {
  background: #3B5998;
  color: white;
}

.fa-twitter {
  background: #55ACEE;
  color: white;
}
.fa-instagram{
    background:hotpink;
    color:white;
}
</style>
<h3>Follow Us On</h3>
<!-- Add font awesome icons -->
<a href="#" class="fa fa-facebook"></a>
<a href="#" class="fa fa-twitter"></a>
<a href="#" class="fa fa-instagram"></a>
</body>
</html>
    </footer>
</body>
</html>


