<?php include('menu2.php');
?>
<!DOCTYPE html>
<?php 
	$emailerr = '';
	$pwerr = '';
	$userstate = '';
	$email = '';
	$password = '';

	//---------if Login button pressed, ---------//
	if(isset($_POST['login'])){
		include 'DB_Operation.php';

		$email = $_POST['email'];
		$password = $_POST['password'];
		if($email==''){ // if Username empty, error message stores
			$emailerr = 'Enter Your Email';
		}
		if($password==''){ // if password empty, error message stores
			$pwerr= 'Enter Password';
		}
		if($emailerr.$pwerr == ''){

			//---------User Login---------//

			$userres = mysqli_query($con,"SELECT * FROM user WHERE email = '$email' AND password = '$password'");
			if(mysqli_num_rows($userres)>0){
				$userrow = mysqli_fetch_assoc($userres);
				$_SESSION['userid']= $userrow['id'];
				$_SESSION['username']= $userrow['username'];
				$_SESSION['type']= 'user';
				$_SESSION['nsacp']= true;
				//---------if success, Patient redirect to his home page ---------//

				header('location: donation2.php');


			}else{
				
					header('location:Visiter(login).php');

				
				}
			}
		}
	


 ?>

<head> 
	<meta charset="utf-8">
	<title>User Login</title>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link  rel = "stylesheet" type="text/css" href="css/log.css"  >
</head>

<body>
<div class="row" id="banner">
		<div class="col-xs-12 col-sm-4 offset-sm-4" >
			<div class="container banner txt-light  " >
			<h2 class="text-center"><b> VISITOR LOGIN</b></h2>
			<div class="container">

				<?php 
				//---Shows the message if create account
				if(isset($_SESSION['sign-success'])){
					if($_SESSION['sign-success']!=''){
						?>
						<p class="alert alert-success text-center">Account Created Successfully.</p>
						<?php
						$_SESSION['sign-success']='';
					}
				} ?>

				<form method="post" action="" >
				  <div class="form-group">
				    <label for="eemail">Email address</label>
				    <input type="email" name="email" class="form-control" id="eemail" aria-describedby="emailHelp" value="<?php echo $email; ?>" placeholder="Enter email">
				    <small  style="color:red"><?php echo $emailerr; ?></small>
				  </div>
				  <div class="form-group">
				    <label for="ppassword">Password</label>
				    <input type="password" name="password" value="<?php echo $password; ?>" class="form-control" id="ppassword" placeholder="Password">
				    <small style="color:red"><?php echo $pwerr; ?></small>

				  </div>
				    <small  style="color:red"><?php echo $userstate; ?></small>
				 	
				  <button type="submit" name="login" class="btn btn-success">Login</button> 

				  <br><a href="visiter(register).php"  class="txt-light">I don't have an Account</a>
				</form>
			</div>
			</div>
		</div>

	</div>




<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>