<?php
include("db.php");


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel = "stylesheet" href ="Style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Views</title>
</head>
<body>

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
                margin-left: 7%;
            }
            nav li a{
                font-weight: bold;
                text-align: center;
            }
            table{
                float: left;
                margin-left: -2%;
                font-size: 10px;
                margin-top: 10%;
                border-spacing: 0 5px;
                
                
            }
            .btn_delete{
                background-color: red;
                color: #fff;
                border: none;
                padding: 5px 10px;
                border-radius: 5px;
                cursor: pointer;
                font-size: 10px;
                float: right;
                margin-right: 20%;

            }
            .btn_update{
                background-color: blue;
                color: #fff;
                border: none;
                padding: 5px 10px;
                border-radius: 5px;
                cursor: pointer;
                font-size: 10px;
                float: right;
                margin-right: 15%;
            }


           

}

</style>
    
    <header class = "header">

    <h1>View_Table</h1>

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

    <table>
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

    <td>

        <div class = 'btn_action'>
        <form action='#' method='POST'>

        <input type='hidden' name='ID' value='$ID'>
        <button class = 'btn_delete' type='submit' name='delete'>DELETE</button>

        </form>
        <form action='update.php' method='POST'>
         <input type='hidden' name='ID' value='$ID'>
        <button class = 'btn_update' type='submit' name='update'>UPDATE</button>
        </form>
        </div>
    </td>
    
    </tr>";


            
                
            


}


    
?>


<?php

//DELETE FUNCTION

if(isset($_POST['delete'])){

    $ID = $_POST['ID'];

    $sql = "DELETE FROM Student_1 WHERE ID='$ID'";

    mysqli_query($conn,$sql);

    header("location:view.php");
}

?>

</table>
</main>
</body>
</html>