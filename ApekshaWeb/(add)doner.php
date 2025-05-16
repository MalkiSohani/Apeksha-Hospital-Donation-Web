<?php include('menu2.php');
?>
<!--Create account form-->

<!DOCTYPE html>
<?php 

	//---------Create USER Account---------//

	if(isset($_POST['submit'])){
		include 'DB_Operation.php';

		//---------Read data from inputs ---------//

		$name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $age = $_POST['age'];
		$gender = $_POST['gender'];
		$blood_group = $_POST['blood_group'];
		
		

		if(mysqli_query($con,"INSERT INTO `doner` (`id`, `name`, `email`, `phone`, `age`, `gender`, `blood_group`) VALUES ( '$id', '$name', '$email', '$phone', '$age', '$gender', '$blood_group')")){
				//---------if success, he will redirect to login page ---------//

			$_SESSION['sign-success'] = 'true';
			header('Location:popup.php');

		}
	}


 ?>
<html>
<head>
	<meta charset="utf-8">
	<title>Doner add</title>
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
			<h2 class="text-center"><b>Blood Donation Form</b></h2>
				<form method="post" action="" >
			<div class="row">
				  <div class=" col-lg-6" >
				    <label for="name">Name</label>
				    <input required type="name" name="name" class="form-control" id="name"  value="" placeholder="Enter Name">
				    <small  style="color:red"></small>
				  </div>

                  <div class="col-lg-6">
				    <label for="eemail">Email address</label>
				    <input required type="email" name="email" class="form-control" id="eemail" aria-describedby="emailHelp" value="" placeholder="Enter email">
				    <small  style="color:red"></small>
				  </div>

                  <div class="col-lg-6">
				    <label for="phone">Contact Numer</label>
				    <input required type="text" name="phone" class="form-control" id="phone" placeholder="0777123456" >
				  </div>

                  <div class="col-lg-6">
				    <label for="age">Age</label>
				    <input required type="text" name="age" class="form-control" id="age" placeholder="Enter Age" >
				  </div>
				 

				  <div class=" col-lg-6" >
				    <label for="">Gender</label>
				    <select class="form-control" name="gender">
				    	<option value="Male">Male</option>
				    	<option value="Female">Female</option>
				    </select>
				  </div>
                  <div class=" col-lg-6" >
				    <label for="">Bool Group</label>
				    <select class="form-control" name="blood_group">
                        <option value="">Select</option>
				    	<option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
				    	
				    </select>
				  </div>
				  
				  
				  
				  <div class=" col-lg-6">
				  	<label for="">&nbsp;</label>
				    	<button type="submit" name="submit" class="btn btn-success form-control">Submit</button> 

				  		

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
