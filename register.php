<?php

if (isset($_POST['reg_user'])) {
$uname=$_POST['uname'];
$fname=$_POST['fname'];
$lname=$_POST['lname'];
$email=$_POST['email'];
$mobno=$_POST['mobno'];
$password=md5($_POST['password']);
$db = mysqli_connect('localhost', 'root', '', 'jvsCafe');

if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
  }

$sqlquery="INSERT INTO useraccount VALUES ('','$uname','$password','$email','$fname','$lname','$mobno','User','1')";
//$result = mysqli_query($db, $sqlquery);
//$user = mysqli_fetch_assoc($result);

if ($db->query($sqlquery) === TRUE) {
?>
	<script>
	  alert("Register successfull");
	</script>
<?php  } else {
    echo "Error: " . $sqlquery . "<br>" . $db->error;
  }
  mysqli_close($db);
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
  <title>JV's Cafe | Register</title>
  <link rel="stylesheet" type="text/css" href="style.css">
  <div class="head">
  	<h2>Register</h2>
  </div>
</head>
<body>
  
	
  <form method="post" action="register.php" class="org-bg">
  	
  	<div class="input-group">
  	  <label>Username</label>
  	  <input type="text" name="uname" required>
  	</div>
  	<div class="input-group" required>
  	  <label>Email</label>
  	  <input type="email" name="email" required>
  	</div>
  	<div class="input-group">
  	  <label>Password</label>
  	  <input type="password" name="password" required>
  	</div>
  	<div class="input-group">
  	  <label>Confirm password</label>
  	  <input type="password" name="cpass" required>
  	</div>
	<div class="input-group">
	   <label>First Name</label>
  	  <input type="text" name="fname" required>
	</div>
	<div class="input-group">
	   <label>Last Name</label>
  	  <input type="text" name="lname">
	</div>
	<div class="input-group">
	   <label>Phone Number</label>
  	  <input type="text" name="mobno" required>
	</div>
  	<div class="input-group">
  	  <button type="submit" class="btn" name="reg_user">Register</button>
  	</div>
  	<p>
  		 <a href="login.php">Sign in</a>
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


