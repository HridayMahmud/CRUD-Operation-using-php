<?php 
include('header.php');
include('dbcon.php');

    if(isset($_GET['id'])){
        $id = $_GET['id'];
    }
    $query = "SELECT * from `students`WHERE `id`='$id' ";
    $result = mysqli_query($connection,$query);
    $row = mysqli_fetch_assoc($result);

?>
<h2 style="text-align:center;">
    Update students
</h2>
<div class="form-container form-group">
<form action="updateData.php?id_new=<?php echo $id; ?>" method="post">
   <label for="firstName">Enter First Name</label>
   <input type="text" class="form-control" value="<?php echo $row['first-name'] ?>"  name="firstName" id="">

   <label for="lastName">Enter Last Name</label>
   <input type="text" class="form-control" value="<?php echo $row['last-name'] ?>" name="lastName" id="">
   <label for="age">Enter age</label>
    <input type="text" class="form-control" value="<?php echo $row['age'] ?>" name="age" id=""><br>
    <input type="submit" name="updateData" class=" form-control btn btn-success" value="Update">
</form>

</div>
<!--display message-->


<?php include('footer.php');?>