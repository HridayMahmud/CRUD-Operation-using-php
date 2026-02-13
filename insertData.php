<?php
    include('dbcon.php');
    if(isset($_POST['addStudent'])){
       
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $age = $_POST['age'];

        if($firstName == "" || empty($firstName)){
            header('location:index.php?message=you need to insert first Name');
        }
        else if($lastName=="" || empty($lastName)){
            header('location:index.php?message=you need to insert your last Name');
        }
        else{
            $query = "insert into `students` (`first-name`, `last-name`, `age`) values ('$firstName', '$lastName', '$age') ";

            $result = mysqli_query($connection,$query);
            if(!$result){
                die("query failed".mysqli_error());
            }
            else{
                header('location:index.php?insert_message=data is added successfully');
            }
        }
    
}


?>