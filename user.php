<html>
    <head>
        <title>User</title>
        <style>
            h1{
                color:  #1B4332;
            }
              th, td {
        border: 1px solid black;   /* Visible border for EVERY cell */
        padding: 10px;             /* Space inside cells */
        text-align: center;
    }
        </style>
    </head>
    <body>
        <h1><center>User list</center></h1>
                <?php
        $servername="localhost";
        $username="root";
        $password="";
        $database="TOURISMDATABASE";
        $conn = new mysqli($servername,$username,$password,$database);
        // if($conn -> connect_error)
        //     {
        //         die("FAILED TO CONNECT".$conn -> connect_error);
        //     }
        //     else{
        //         echo"CONNECTED SUCCESSFULLY";
        //     }

            if(isset($_POST['user']))
                {
                    $name=$_POST['name'];
                     $mobile=$_POST['mobile'];
                      $email=$_POST['email'];
                       $password=$_POST['password'];

            $sql="INSERT INTO TOURISMTABLE(FULL_NAME,MOBILE_NO,EMAIL_ID,PASSWORD) VALUES ('$name','$mobile','$email','$password')";
               if($conn -> query($sql) === TRUE)
                {
                    header("Location: homepage.php");
        exit();
                }else{
                    echo("ERROR IN INSERING DATA".$conn -> error);
                }

                }


                    if(isset($_POST['login']))
                {
                    $admin_id="admin@gmail.com";
                     $admin_pass="admin123";
                    
if ($_POST['login_id'] == $admin_id && $_POST['password'] == $admin_pass) {
    // This runs if the input matches your variables
    header("Location: admindashboard.php");
    exit();

    } else {
       echo"<script>alert('Invalid Email or Password!'); window.location.href='adminlogin.php';</script>";
    }
                }


                 echo "<table style='width: 100%; border: 10px solid #2D3436 ; border-collapse: collapse;' cellspacing='10' cellpadding='10'>";
        echo "<tr style='background-color: #f2f2f2;'><th>NAME</th><th>EMAIL ID</th><th>MOBILE NO.</th><th>PASSWORD</th></tr>";
         
          $sql="SELECT * FROM TOURISMTABLE";
        $result= $conn -> query($sql);
        if($result->num_rows>0)
            {
                  while($row = $result->fetch_assoc()) 
                    {
                        echo"<tr><td>".$row['FULL_NAME'].
                        "</td><td>".$row['EMAIL_ID']."</td><td>".
                        $row['MOBILE_NO']."</td><td>".
                        $row['PASSWORD']."</td></tr>";
                     
                    }
                    echo"</table>";
            }
            else{
                echo" NO RECORD FOUND";
            }


            ?>
    </body>
</html>