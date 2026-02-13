<?php
    include('dbcon.php');
    if(isset($_POST['updateData'])){

        if(isset($_GET['id_new'])){
            $new_id = $_GET['id_new'];
        }
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $age = $_POST['age'];


        if($firstName == "" || empty($firstName)){
            header('location:updatePage.php?message=You need to insert firstName');
        }
         else if($lastName == "" || empty($lastName)){
            header('location:updatePage.php?message=You need to insert lastName');
        }
        else{
            $query = "UPDATE `students`
            SET `first-name` = '$firstName',
                 `last-name` = '$lastName',
                 `age` = '$age'
                 WHERE `id` = '$new_id'";

             $result = mysqli_query($connection,$query);
             if(!$result){
                die("update failed".mysqli_error($connection));
             }
             else{
                header('location:index.php?updateMessage=data updated successfully');
             }
        }
        

    }

?>