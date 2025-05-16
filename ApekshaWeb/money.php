<?php include('menu2.php');
?>
<!DOCTYPE html>
<?php 

	include 'DB_Operation.php';
	//$con= get_connection();
	$id="";$titel="" ;$price="";$card="";$cvv="";$month="";$active ="";$year="";$featured="";
	$msg="";
	
    if(isset($_POST['upload'])){

        $featured= $_POST['featured'];
		$titel = $_POST['titel'];
        $price = $_POST['price'];
        $card = $_POST['card'];
        $cvv = $_POST['cvv'];
		$month= $_POST['month'];
		$year= $_POST['year'];
		$active = $_POST['active'];

		if(mysqli_query($con,"INSERT INTO `money2` (`id`,`featured`, `titel`, `price`, `card`, `cvv`,`month`, `year`,`active`) VALUES ('$id', '$featured', '$titel', '$price', '$card', '$cvv','$month','$year', '$active')")){
			//---------if success, he will redirect to login page ---------//

		$_SESSION['sign-success'] = 'true';
		header('Location:popup.php');

	}
}


 ?>
<html>
<head>
	<meta charset="utf-8">
	<title>Money Donetion</title>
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
			<h2 class="text-center"><b>Money Donetion</b></h2><br>

                      
				<form method="post" action=""  enctype="multipart/form-data">
			<div class="row">
            <div class=" col-lg-7" >
				    <label for="">Payment Methode</label><br>
                    
                        <img src="image/pay3.png"alt="" width="80px" hight="50px">
                        <input type="radio" name="featured" value="Visa">Visa<br>
                        <img src="image/pay5.png"alt="" width="80px" hight="50px">
                        <input type="radio" name="featured" value="PayPal">PayPal<br>
                        <img src="image/pay4.png"alt="" width="80px" hight="50px">
                        <input type="radio" name="featured" value="MasterCard">MasterCard
				    
				</div>
				  <div class=" col-lg-7" >
				    <label for="titel">Owner Name</label>
				    <input required type="titel" name="titel" class="form-control" id="titel"  value="" placeholder="Enter Owner Name">
				    <small  style="color:red"></small>
                    </div>

                  <div class=" col-lg-7" >
				    <label for="price">Price</label>
				    <input required type="price" name="price" class="form-control" id="price"  value="" placeholder="Enter Price">
				    <small  style="color:red"></small>
				  </div>

                  <div class=" col-lg-4">
				    <label for="card">Card Number</label>
				    <input required type="card" name="card" class="form-control" id="card"  value="" placeholder="Enter Card Number">
				    <small  style="color:red"></small>
				  </div>

                  <div class=" col-lg-3" >
				    <label for="ccv">CVV</label>
				    <input required type="cvv" name="cvv" class="form-control" id="cvv"  value="" placeholder=" CVV">
				    <small  style="color:red"></small>
                  </div>
				  <div class=" col-lg-4" >
				    <label for="">Expired Date</label>
					 <br><select class="month" name="month">
					  <option value="Jan">Jan</option>
                      <option value="Feb">Feb</option>
                      <option value="Mar">Mar</option>
                      <option value="Apr">Apr</option>
                      <option value="May">May</option>
                      <option value="Jun">Jun</option>
                      <option value="Jul">Jul</option>
                      <option value="Aug">Aug</option>
                      <option value="Sep">Sep</option>
                      <option value="Oct">Oct</option>
                      <option value="Nov">Nov</option>
                      <option value="Dec">Dec</option>
				    </select>
					
				    <select class="year" name="year">
					<option value="2021">2021</option>
                    <option value="2022">2022</option>
                    <option value="2023">2023</option>
                    <option value="2024">2024</option>

				    </select>
				  </div>
                  
				 <div class=" col-lg-7" >
				 <br><input type="checkbox" name="active" value="Yes"> I confirm all details above and save
                  card for further payment<br>
                  </div>
                  </div>
            
				  <div class=" col-lg-7">
				  	<label for="">&nbsp;</label>
				    	<button type="submit" name="upload" class="btn btn-success form-control">Pay</button> 
				  </div>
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