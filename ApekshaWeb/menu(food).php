<?php


 include('DB_Operation.php');

?>
<html>
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
                    <h3><b>Fruits</b></h3>
                    <p>Certain foods, including fruits, contain health-promoting compounds that may slow<br> tumor 
                        growth and reduce certain
                        side effects of treatment to help ease your road to <br> recovery.</p>

                        
                        </div>
                        <div class ="image">
                        <img src = "image/foodmenu3.png" alt="">
 
                </div>
               
            <div>

        </div>

    </div>


</section>

<!------------------------------------------------------------------------------------------------->
<section class="dishes" id ="dishes">
    <h3 class="sub-heading"><b>Fruits Menu</b></h3>

    <?php
   
    $sql2 = "SELECT * FROM food WHERE active ='Yes' AND  featured='Yes' LIMIT 6";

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
            <span>Rs.<?php echo $price; ?></span>

            <a href="money.php" class="btn">Add to cart</a>
            </div>
            </div>
           <?php
        }

    }
    else{
        echo"<div class='error'>Food not available.</div>";
    }
    ?>

</section>

</body>

</html>
<?php 
include('social.php');

include('footer.php');

?>

