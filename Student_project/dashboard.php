<?php
include("db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel = "stylesheet" href = "style.css">
    <title>Dashboard</title>
</head>
<bod>
    <style>
 @media only screen and (max-width: 768px) {

            header{

                background-color: #004d40;
                color: #fff;
                text-align: center;
                padding: 80px;

            }
           .header h1{
                text-decoration: none;
                color: #fff;
                font-size: 50px;
                margin-left: 10%;
            }
            nav li a{
                font-weight: bold;
                text-align: center;
            }
            .table{
                float: left;
                margin-left: 5%;
                font-size: 12px;
                margin-top: 10%;
                border-spacing: 0 5px;
                
                
            }
}

</style>
    <header class = "header">
        
    <h1>Dashboard</h1>

</header>

<nav>

    <ul>
        
        <li><a href="register.php">Register</a></li>
        <li><a href="view.php">View</a></li>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="index.php">Home</a></li>
    </ul>

</nav>

<main>

    <table class = "table">
            <tr> 
                <th>ID</th>
            <th>FirstName</th>
            <th>LastName</th>
            <th>Department</th>
            <th>Year</th>
            </tr>
        




        <?php

            $sql = "SELECT * FROM Student_1";

$result = mysqli_query($conn, $sql);



//selecting data from database and displaying it in table

while($row = mysqli_fetch_array($result)){
    $ID = $row['ID'];
    $FirstName= $row['FirstName'];
    $LastName= $row['LastName'];
    $Dpt= $row['Departement'];
    $Year= $row['Year'];

    echo "
    <tr>
    <td>$ID</td>
    <td >$FirstName</td>
    <td >$LastName</td>
    <td >$Dpt</td>
    <td>$Year</td>
    
    </tr>";

}


    
?>

</table>
</main>
</body>
</html>