<?php
include("db.php");

if(isset($_POST['update'])){

    $ID = $_POST['ID'];

    $sql = "SELECT * FROM Student_1 WHERE ID='$ID'";
    $result = mysqli_query($conn,$sql);

    $row = mysqli_fetch_array($result);

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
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
            .upt h1{
                text-align: center;
                font-size: 40px;
                margin-left: -34%;
                margin-top: -10%;
            }
            .update_form{
                margin-top: 15%;
                text-align: left;
                margin-left: 10%;
                width: 80%;
                height: auto;

            }
}

    </style>

    <header>
    
<div class="upt"><h1>Update Form</h1></div>
</header>

<div class="update_form">
    
<form method="POST" action="#">

<label for="ID">ID:</label><br>
<input type="text" name="ID" value="<?php echo $row['ID']; ?>">

<label for="FirstName">First Name:</label><br>
<input type="text" name="FirstName" value="<?php echo $row['FirstName']; ?>">

<label for="LastName">Last Name:</label><br>
<input type="text" name="LastName" value="<?php echo $row['LastName']; ?>">

<label for="Departement">Department:</label><br>
<input type="text" name="Departement" value="<?php echo $row['Departement']; ?>">

<label for="Year">Year:</label><br>
<input type="text" name="Year" value="<?php echo $row['Year']; ?>">

<button class ="save_btn"type="submit" name="save">SAVE UPDATE</button><br><br>
<a href="view.php"><button class="cancel_btn" type="button" name="cancel">CANCEL</button></a>

</form>
</div>
<?php
include("db.php");

if(isset($_POST['save'])){

$ID = $_POST['ID'];
$FirstName = $_POST['FirstName'];
$LastName = $_POST['LastName'];
$Dpt = $_POST['Departement'];
$Year = $_POST['Year'];


$sql = "UPDATE Student_1 SET 
FirstName='$FirstName',
LastName='$LastName',
Departement='$Dpt',
`Year`='$Year'

WHERE ID='$ID'";


mysqli_query($conn,$sql);

header("location:view.php");

}

?>
</body>
</html>