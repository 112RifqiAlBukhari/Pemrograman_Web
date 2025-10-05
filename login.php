
<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Glassmorphism Login Page | @coding.pixel</title>
	<link rel="stylesheet" href="login.css">
	<link rel="icon" href="foto/Eventease-logo.png" type="image/x-icon">
</head>
<body>
	<section>
		<div class="leaves">
			<div class="set">
				<div><img src="foto/leaf_01.png"></div>
				<div><img src="foto/leaf_02.png"></div>
				<div><img src="foto/leaf_03.png"></div>
				<div><img src="foto/leaf_04.png"></div>
				<div><img src="foto/leaf_01.png"></div>
				<div><img src="foto/leaf_02.png"></div>
				<div><img src="foto/leaf_03.png"></div>
				<div><img src="foto/leaf_04.png"></div>
			</div>
		</div>
		<img src="foto/bg.jpg" class="bg">
		<img src="foto/girl.png" class="girl">
		<img src="foto/trees.png" class="trees">
		<div class="login">
    <h2>Sign In</h2>
    <form action="verifikasi.php" method="post">
        <div class="inputBox">
            <input type="text" name="username" placeholder="Username">
        </div>
        <div class="inputBox">
            <input type="password" name="password" placeholder="Password">
        </div>
        <div class="inputBox">
            <input type="submit" value="Login" id="btn">
            <a href="dashboard.php"></a>
        </div>
    </form>
    <div class="group">
        <a href="#">Forget Password</a>
        <a href="#">Signup</a>
    </div>
</div>
		
	</section>
</body>
</html>

