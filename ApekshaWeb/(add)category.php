<?php include('menu2.php');
?>

<!DOCTYPE html>
<?php 


	include 'DB_Operation.php';

    $titel="" ;$name="";$featured = "";$active ="";
	$msg="";
	$arryType = array('jpeg','jpg','png');
	$path="image/";

    if(isset($_POST['upload'])){

		$titel = $_POST['titel'];
		$featured = $_POST['featured'];
		$active = $_POST['active'];

		$temp_name=$_FILES['name']['tmp_name'];
		$name= $_FILES['name']['name'];
		$ext= explode(".",$name);

        $name = $path.$name;


		if(in_array($ext[1],$arryType)){

			//$image64= base64_encode(file_get_contents($temp_name));
			//$img = "data:image/;base64,".$image64;
			
			if(mysqli_query($con,"INSERT INTO `category` (`titel`, `name`,  `featured`, `active`) VALUES ( '$titel','$name','$featured','$active')")){
				move_uploaded_file($temp_name,$name);
				header('Location:category.php');

			}
			else{
				//$msg="<p style=color:red; >Error:".mysqli_error($con)."</p>";
				header('Location:(add)category.php');

			}
		}
		
	}
		


 ?>
<html>
<head>
	<meta charset="utf-8">
	<title>Category add</title>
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
			<h2 class="text-center"><b>CATEGORY ADD</b></h2>
				<form method="post" action=""  enctype="multipart/form-data">
			<div class="row">
				  <div class=" col-lg-7" >
				    <label for="titel">Titel</label>
				    <input required type="titel" name="titel" class="form-control" id="titel"  value="" placeholder="Enter Category">
				    <small  style="color:red"></small>
				  </div>
                  <div class=" col-lg-7" >
				    <label for="">Select Image</label><br>

                        <input type="file" name="name">
				  </div>
                  <div class=" col-lg-7" >
				    <label for="">Featured</label><br>

                        <input type="radio" name="featured" value="Yes">Yes
                        <input type="radio" name="featured" value="No">No
				    
				  </div>
				  <div class=" col-lg-7" >
                  <label for="">Active</label><br>
				    
                        <input type="radio" name="active" value="Yes">Yes
                        <input type="radio" name="active" value="No">No
				   
				    
				  </div>
				  <div class=" col-lg-7">
				  	<label for="">&nbsp;</label>
				    	<button type="submit" name="upload" class="btn btn-success form-control">Add Category</button> 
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