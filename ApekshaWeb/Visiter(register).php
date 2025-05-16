<!--Create account form-->
<?php include('menu2.php');
?>
<!DOCTYPE html>
<?php 

	//---------Create USER Account---------//

	if(isset($_POST['createacc'])){
		include 'DB_Operation.php';

		//---------Read data from inputs ---------//

		$name = $_POST['name'];
		$gender = $_POST['gender'];
		$email = $_POST['email'];
		$password = $_POST['password'];
		$contact = $_POST['contact'];
		

		if(mysqli_query($con,"INSERT INTO `user` (`name`, `gender`, `email`, `password`,`contact`) VALUES ( '$name', '$gender', '$email', '$password', '$contact')")){
				//---------if success, he will redirect to login page ---------//

			$_SESSION['sign-success'] = 'true';
			header('Location:Visiter(login).php');

		}
	}


 ?>
<html>
<head>
	<meta charset="utf-8">
	<title>User Register</title>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link  rel = "stylesheet" type="text/css" href="css/log.css"  >
	
</head>
<body>

	
	<?php 

	 ?>
	<div class="row" id="banner">
		<div class="col-xs-12 col-sm-6 offset-sm-3" >
			<div class="container banner txt-light  " >
			<h2 class="text-center"><b>VISITOR SIGNUP</b></h2>
				<form method="post" action="" >
			<div class="row">
				  <div class=" col-lg-6" >
				    <label for="name">Name</label>
				    <input required type="name" name="name" class="form-control" id="name"  value="" placeholder="Enter Name">
				    <small  style="color:red"></small>
				  </div>
				  <div class=" col-lg-6" >
				    <label for="">Gender</label>
				    <select class="form-control" name="gender">
				    	<option value="Male">Male</option>
				    	<option value="Female">Female</option>
				    </select>
				  </div>
				  <div class="col-lg-6">
				    <label for="eemail">Email address</label>
				    <input required type="email" name="email" class="form-control" id="eemail" aria-describedby="emailHelp" value="" placeholder="Enter email">
				    <small  style="color:red"></small>
				  </div>
				 
				  <div class="col-lg-6">
				    <label for="contact">Contact Numer</label>
				    <input required type="text" name="contact" class="form-control" id="contact" placeholder="0777123456" >
				  </div>
				  <div class=" col-lg-6">
				    <label for="ppassword">Password</label>
				    <input required type="password" name="password" value="" class="form-control" id="ppassword" placeholder="Password">
				    <small style="color:red"></small>

				  </div>
				  <div class=" col-lg-6">
				  	<label for="">&nbsp;</label>
				    	<button type="submit" name="createacc" class="btn btn-success form-control">Create Account</button> 

				  		<br><a href="visiter(login).php" class="txt-light">I have an Account</a>

				  </div>
				 	
				  
			</div>
				</form>
			</div>
		</div>

	</div>




<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>