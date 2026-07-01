<?php

include("db.php");


if(isset($_POST['submit'])){

    $ID = $_POST['ID'];
    $FirstName= $_POST['FirstName'];
    $LastName= $_POST['LastName'];
    $Dpt= $_POST['Departement'];
    $Year= $_POST['Year'];

     $check = mysqli_query($conn, "SELECT * FROM Student_1 WHERE ID = '$ID'");

     if(mysqli_num_rows($check) > 0){

        echo "<script>alert('Student ID Exit')</script>";

     } else{
        $sql = "INSERT INTO Student_1(ID, FirstName, LastName, Departement, `Year`) VALUES('$ID', '$FirstName', '$LastName', '$Dpt', '$Year')";
        $result = mysqli_query($conn, $sql);

       

         Header("location:view.php");
     }

     
    
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
  <header class = "header">
<h1>Student Registration</h1>
</header>

<nav>

    <ul>
        <li><a href="register.php">Register</a></li>
        <li><a href="view.php">View</a></li>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="index.php">Home</a></li>
    </ul>

</nav>
<form action="#" method ="POST">
<div class="create">
<label for="ID">Registration ID:</label><br>
<input type = "text" name = "ID" id="ID" required><br>

<label for="FirstName">FirstName:</label><br>
<input type = "text" name = "FirstName" id="FirstName" required><br>

<label for="LastName">LastName:</label><br>
<input type = "text" name = "LastName" id="LastName" required><br>

<label for="Departement">Department:</label><br>
<input type = "text" name = "Departement" id="Departement" required><br>

<label for="Year">Year:</label><br>
<input type = "text" name = "Year" id="Year" required><br>

<button type="submit" name="submit">Register</button>
 </div>
</form>

<style>

        @media only screen and (max-width: 768px) {

            header{

                background-color: #004d40;
                color: #fff;
                text-align: center;
                padding: 80px;

            }
            .header h1{
                text-align: center;
                font-size: 40px;
                margin-left: 8%;
                margin-top: -10%;
            }
            .create{
                margin-top: 15%;
                text-align: left;
                margin-left: 10%;
                width: 80%;
                height: auto;

            }
            


}

    </style>
</body>
</html>