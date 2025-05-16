<?php

 include('DB_Operation.php');

 ?>
<html>
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet" >
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.min.js" ></script>
    <link rel = "stylesheet"href = "https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" >
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.3/css/fontawesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/css/all.min.css" integrity="sha512-YWzhKL2whUzgiheMoBFwW8CKV4qpHQAEuvilg9FAn5VJUDwKZZxkJNuGM4XkWuk94WCrrwslk8yWNGmY1EduTA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link  rel = "stylesheet" href="css/homefood.css">

</head>
<?php include('navbar.php');

?>
<body>

<section class= "foodhome" id="foodhome">
    <div class="home-slider">
        <div class="wrapper">
            <div class="slide">
            
                <div class="content">
                
                    <span><b>Our Special Donation</b></span>
                    <h3><b>Other Item</b></h3>
                    <p>People with cancer may have conditions caused by the cancer<br> or
                         its treatment. Find drugs approved for some of these cancer-related conditions.</p>

                        
                        </div>
                        <div class ="image">
                        <img src = "image/seni10.png" alt="">
 
                </div>
               
            <div>

        </div>

    </div>


</section>


<!------------------------------------------------------------------------------------------------->
<section class="dishes" id ="dishes">
    <h3 class="sub-heading"><b>Other Menu</b></h3>
    

    <?php
    
   
    $sql2 = "SELECT * FROM other WHERE active ='Yes' AND  featured='Yes' LIMIT 6";

    $res2 = mysqli_query($con,$sql2);

    $count2 = mysqli_num_rows($res2);

    if($count2>0)
        {
        while($row=mysqli_fetch_assoc($res2))
        {
            $id = $row['id'];
            $title = $row['titel'];
            $price = $row['price'];
            $description = $row['description'];
            $name = $row['name'];
           ?>
          
           <div class="box-container">
           <div class="box">
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-eye"></a>
            <div class=" img">
            <?php
             if($name=="")
             {
                 echo "<div class='error'>Image not available.</div>";

             } 
             else{
                 ?>
                  <img src="<?php echo $row['name'];?>" width="100" height="100">
                  
                 <?php

             }
             ?>

            <h3><?php echo $title; ?></h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>

            </div>
            <P><?php echo $description;?> </p>
            <span>Rs.<?php echo $price; ?></span><br>
            <a  href="money.php" class="btn">Add to cart</a>

            

        
            </div>
        </div>

           <?php
        }

    }
    else{
        echo"<div class='error'>other not available.</div>";
    }
   
    ?>

</section>



</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>

</html>
<?php 

include('social.php');

include('footer.php');

?>
