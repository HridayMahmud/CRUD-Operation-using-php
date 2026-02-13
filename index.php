<?php include('header.php');?>
<?php include('dbcon.php');?>




         <div class="titleAndButton">
               <h1>All students</h1>
               <button  class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Add Students</button>
         </div>
         
         <table class="table table-hover table-bordered table-striped">
        <thead> 
            <tr>
                <th>Id</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Age</th>
                <th>Update</th>
                <th>Delete</th>
            </tr>
            
        </thead>
        <tbody>
            <?php
                $query = "select * from `students` ";

                $result = mysqli_query($connection,$query);
                if(!$result){
                    die('error'.mysql_error());
                }
                else{
                    while($row = mysqli_fetch_assoc($result)){
                        ?>
                         <tr>
                <td><?php echo $row['id'] ?></td>
                <td><?php echo $row['first-name'] ?></td>
                <td><?php echo $row['last-name'] ?></td>
                <td><?php echo $row['age'] ?></td>
                <td><a href="updatePage.php?id=<?php echo $row['id'];?>" name="update"  class="btn btn-primary">Update</a></td>
                <td><a href="deletePage.php?id=<?php echo $row['id']; ?>"name="delete" class="btn btn-danger">Delete</a></td>
                
             </tr>
                        <?php
                    }
                   
                }
            ?>
            
        
        </tbody>
    </table>
    
    <!--display message-->
    <?php
        if(isset($_GET['message'])){
            echo "<h6 style='color:red;font-weight:bold;text-align:center;'>".$_GET['message']."</h6>";
        }
    ?>
    <!--insertion message-->
    <?php
        if(isset($_GET['insert_message'])){
            echo "<h6>".$_GET['insert_message']."</h6>";
        }
    ?>
    <?php
    if(isset($_GET['updateMessage'])){
        echo "<h6>".$_GET['updateMessage']."</h6>";
    }
    ?>
     <?php
    if(isset($_GET['delete_message'])){
        echo "<h6>".$_GET['delete_message']."</h6>";
    }
    ?>


<!-- Modal insert form -->
 <form action="insertData.php" method="post">

 <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Students</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
    
       <div class="form-group">
        <label for="firstName">Enter First Name</label>
        <input type="text" name="firstName" class="form-control" id="">

        <label for="lastName">Enter Last Name</label>
        <input type="text" name="lastName" class="form-control" id="">

        <label for="age">Enter Age</label>
        <input type="text" name="age" class="form-control" id="">
       </div>

      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <input type="submit" class="btn btn-success" name="addStudent" value="Add">
      </div>
      
    </div>
  </div>
</div>
 </form>


    <?php include('footer.php');?>
   