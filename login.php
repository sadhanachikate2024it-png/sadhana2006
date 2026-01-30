<!doctype html>
<html lang="en">
<?php
$con=mysqli_connect("localhost","root","","eyecare")or die("database error");
?>
	<head>
		<!-- Required meta tags -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

		<!-- Meta -->
		<meta name="description" content="Responsive Bootstrap Dashboards">
		<meta name="author" content="Bootstrap Gallery">
		<link rel="shortcut icon" href="img/favicon.svg" />

		<!-- Title -->
		<title>Online Eyecare</title>

		<!-- *************
			************ Common Css Files *************
			************ -->
		<!-- Bootstrap CSS -->
		<link rel="stylesheet" href="admin/css/bootstrap.min.css" />

		<!-- Master CSS -->
		<link rel="stylesheet" href="admin/css/main.css" />

	</head>

	<body class="authentication">

		<!-- Container start -->
		<div class="container">

			<form action="login.php" method="POST">
				<div class="row justify-content-md-center">
					<div class="col-xl-4 col-lg-5 col-md-6 col-sm-12">
						<div class="login-screen">
							<div class="login-box">
								<a href="#" class="login-logo">
									Login Here
								</a>
								<h5>Welcome back,<br />Please Login to your Account.</h5>
								<div class="form-group">
									<input type="text" class="form-control" placeholder="Username" name="uname" />
								</div>
								<div class="form-group">
									<input name="pass" type="password" class="form-control" placeholder="Password" />
								</div>
								
								<div class="m-0">
									<button type="submit" name="login" class=" btn btn-secondary">Login</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</form>

		</div>
		<!-- Container end -->
		
	</body>

</html>
<?php
if(isset($_POST['login']))
{
    
    $uname=$_POST['uname'];
    $pass=$_POST['pass'];
    
    $res=mysqli_query($con,"SELECT * FROM admin WHERE USERNAME='".$uname."' && PASSWORD='".$pass."'");
    $row=mysqli_fetch_row($res);


   $res1=mysqli_query($con,"SELECT * FROM hospital1 WHERE h_uname='".$uname."' && h_password='".$pass."'");
    $row1=mysqli_fetch_row($res1);

   if($num=mysqli_num_rows($res)>0)
     {
     session_start();
     $_SESSION['admin']=$row[0];

    echo'
    <script>
        window.location.href="admin/index.php";
    </script>
    ';
    }
   else if($num1=mysqli_num_rows($res1)>0)
     {
     session_start();
     $_SESSION['hospital']=$row1[0];

    echo'
    <script>
   window.location.href="hospital/index.php";
    </script>
    ';
    }
   
    
    else
    {
        echo'
    <script>
    alert("Wrong Username & Password ");
   window.location.href="login.php";
    </script>
    ';
    }
}
?>
