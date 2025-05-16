<?php 
	session_start();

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

    <title>Admin Management</title>
  </head>

  

  <body>
      <div class="container">
          <div class="row">
              <div class="col-md-12 mt-4">
                  <div class="card">
                      <div class="card-header">
                          <h4 class="card-title">Blood Donor Management</h4>

                      </div>              
                      <div class="form-group">
                                  <div class="col-md-6">
                                  <br>
        
                                    <a href =" (add)doner.php  "class = "btn btn-primary">Add Doner</a>
                                     
                                 </div>
                             </div>
                          </form>
                          
        
        <table class = "table table-bordered">
            <thead>
                <tr>
                    
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Contact Number</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Blood Group</th>
                    <th>Action</th>
                </tr>

             </thead>
             <tbody>
               
                 <?php
                
                 /////////////////////////////Delete////////////////////////
                 
                 if(isset($_GET['delete'])){
                    $delete=$_GET['delete'];
                
                    $query="DELETE FROM doner WHERE id =$delete ";
                    $del=$con->query($query);
                    if($del){
                        header('location:doner.php');
                    }else{
                        echo"SOMETHING WENT WRONG";
                    }
                }
                
                 $sel="SELECT * FROM doner";
                 $query=$con->query($sel);
                 while($row=$query->fetch_assoc()){
                 ?>
                 <tr>
                                    
                                    <td><?php echo $row['id'];?></td>
                                    <td><?php echo $row['name'];?></td>
                                    <td><?php echo $row['email'];?></td>
                                    <td><?php echo $row['phone'];?></td>
                                    <td><?php echo $row['age'];?></td>
                                    <td><?php echo $row['gender'];?></td>
                                    <td><?php echo $row['blood_group'];?></td>
                                    
                                   

                     <td>
                     <a href ="doner.php?delete=<?php echo $row['id'];?>"class = "btn btn-danger">Delete</a>

                    
                    

                    
                         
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