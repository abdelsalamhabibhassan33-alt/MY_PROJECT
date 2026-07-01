<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home page</title>
    <link rel ="Stylesheet" href ="style.css">
</head>
<body>

<style>
        @media only screen and (max-width: 768px) {

            header{

                background-color: #004d40;
                color: #fff;
                text-align: center;
                padding: 30px;

            }
            header a{
                text-decoration: none;
                color: #fff;
                font-size: 25px;
                margin-left: -2%;
            }
            .container {
                width: 100%;
                padding: 10px;
            }
            .container h2 {
                text-align: center;
                font-size: 35px;
                float: left;
                margin-left: 22%;
            }
            .container p {
                text-align: center;
                font-size: 20px;
                float: left;
                margin-left: 3%;
                font-weight: bold;
            }
            .container a{
                float: left;
                margin-left: 37%;
                margin-top: 10%;
            }
            nav li a{
                font-weight: bold;
                text-align: center;
                
            }
            



        }
        

    </style>
    <header>
        <a href = "index.php"><i>Std_Reg</i></a>
</header>

<nav>

    <ul>
        
         <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="register.php">Register</a></li>
        <li><a href="view.php">View</a></li>
        <li><a href="index.php">Home</a></li>
        
       
    </ul>

</nav>

<section>
    <div class="container">

        <h2>Welcome to the Student Registration System</h2><br>

        <p>This is the home page of the student registration system.<br>
             Use the button to register new students,
             view existing records, or access the dashboard.<br></p><br>

        <a href="register.php">Register</a>
    </div>

</section>
</body>

</html>