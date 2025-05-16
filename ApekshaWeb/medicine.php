<?php 
	session_start();
    include('menu2.php');


	include 'DB_Operation.php';

 ?>


<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KyZXEAg3QhqLMpG8r+8fhAXLRk2vvoC2f3B09zVXn8CA5QIVfZOJ3BCsw2P0p/We" crossorigin="anonymous">
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

     <!-- jQuery library -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

     <!-- Popper JS -->
     <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>

     <!-- Latest compiled JavaScript -->
     <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <title>Medicine Management</title>
  </head>

  

  <body>
      <div class="container">
          <div class="row">
              <div class="col-md-12 mt-4">
                  <div class="card">
                      <div class="card-header">
                          <h4 class="card-title">Medicine Management</h4>

                      </div>              
                      <div class="form-group">
                                  <div class="col-md-6">
                                  <br>
        
                                    <a href =" (add)medicine.php  "class = "btn btn-primary">Add Medicine </a>
                                     
                                 </div>
                             </div>
                          </form>
                          
        
        <table class = "table table-bordered">
            <thead>
                <tr>
                    
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Category</th>
                    <th>Featured</th>
                    <th>Active</th>
                    <th>Action</th>
                </tr>

             </thead>
             <tbody>
               
                 <?php
                
                 /////////////////////////////Delete////////////////////////
                 
                 if(isset($_GET['delete'])){
                    $delete=$_GET['delete'];
                
                    $query="DELETE FROM medicine WHERE id =$delete ";
                    $del=$con->query($query);
                    if($del){
                        header('location:medicine.php');
                    }else{
                        echo"SOMETHING WENT WRONG";
                    }
                }
                
                 $sel="SELECT * FROM medicine ";
                 $query=$con->query($sel);
                 while($row=$query->fetch_assoc()){
                     $name=$row['name'];
                 ?>
                 <tr>
                                    <td><?php echo $row['id'];?></td>
                                    <td><?php echo $row['titel'];?></td>
                                    <td><?php echo $row['description'];?></td>
                                    <td><?php echo $row['price'];?></td>
                                    <td><img src="<?php echo $row['name'];?>" width="100" height="100"></td>
                                    <td><?php echo $row['category'];?></td>
                                    <td><?php echo $row['featured'];?></td>
                                    <td><?php echo $row['active'];?></td>
                                    

                                    
                                
                     <td>
                     <a href ="medicine.php?delete=<?php echo $row['id'];?>"class = "btn btn-danger">Delete</a>

                
                         
                     </td>



                 </tr>

                 <?php
                 }
                 ?>
                

                
             </tbody>
        </table>

                      </div>
                  </div>
              </div>
          </div>
      </div>
   

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-U1DAWAznBHeqEIlVSCgzq+c9gqGAJn5c/t99JyeKa9xxaYpSvHU5awsuZVVFIhvj" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js" integrity="sha384-eMNCOe7tC1doHpGoWe/6oMVemdAVTMs2xqW4mwXrXsW0L84Iytr2wi5v2QjrP/xp" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.min.js" integrity="sha384-cn7l7gDp0eyniUwwAZgrzD06kc/tftFf19TOAs2zVinnD/C7E91j9yyk5//jjpt/" crossorigin="anonymous"></script>
    -->
  </body>
</html>

