<?php include('menu2.php');
?>
<!--Create account form-->

<!DOCTYPE html>
<?php 

	//---------Create USER Account---------//

	if(isset($_POST['createacc'])){
		include 'DB_Operation.php';

		//---------Read data from inputs ---------//

		$name = $_POST['name'];
		$gender = $_POST['gender'];
		$email = $_POST['email'];
		$description = $_POST['description'];
		$contact = $_POST['contact'];
		

		if(mysqli_query($con,"INSERT INTO `almsgiving` (`name`, `gender`, `email`, `description`,`contact`) VALUES ( '$name', '$gender', '$email', '$description', '$contact')")){
				//---------if success, he will redirect to login page ---------//

			$_SESSION['sign-success'] = 'true';
			header('Location:popup.php');

		}
	}


 ?>
<html>
<head>
	<meta charset="utf-8">
	<title>Almsgiving</title>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link  rel = "stylesheet" type="text/css" href="css/category.css"  >
	
</head>
<body>

	
	<?php 

	 ?>
	<div class="row" id="banner">
		<div class="col-xs-12 col-sm-6 offset-sm-3" >
			<div class="container banner txt-light  " >
			<h2 class="text-center"><b>Almsgiving From</b></h2>
				<form method="post" action="" >
			<div class="row">
				  <div class=" col-lg-7" >
				    <label for="name">Name</label>
				    <input required type="name" name="name" class="form-control" id="name"  value="" placeholder="Enter Name">
				    <small  style="color:red"></small>
				  </div>
				  <div class=" col-lg-7" >
				    <label for="">Gender</label>
				    <select class="form-control" name="gender">
				    	<option value="Male">Male</option>
				    	<option value="Female">Female</option>
				    </select>
				  </div>
				  <div class="col-lg-7">
				    <label for="eemail">Email address</label>
				    <input required type="email" name="email" class="form-control" id="eemail" aria-describedby="emailHelp" value="" placeholder="Enter email">
				    <small  style="color:red"></small>
				  </div>
				 
				  <div class="col-lg-7">
				    <label for="contact">Contact Numer</label>
				    <input required type="text" name="contact" class="form-control" id="contact" placeholder="0777123456" >
				  </div>
				  <div class=" col-lg-7" >
				    <label for="description">Message</label><br>
				    <textarea  name="description" cols="30"rows="5" class="form-control" placeholder="Enter Massage"></textarea>
				  </div>

				  <div class=" col-lg-7">
				  	<label for="">&nbsp;</label>
				    	<button type="submit" name="createacc" class="btn btn-success form-control">Submit</button> 

				  		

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