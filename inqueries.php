<html>
    <head>
        <title>Inqueries</title>
        <style>
            body{
                background-color: lightgray;
            }
            .container
            {
                background-color: antiquewhite;
                border: 5px solid white;
                padding: 10px;
                font-size: 15px;
                margin-bottom: 10px;
            }
        </style>
    </head>
<body>
    <h1><center>User Inqueries</center></h1>
<?php
  
 $servername="localhost";
       $username="root";
       $password="";
       $database="INQUERY";
       $conn= new mysqli($servername,$username,$password,$database);
       if($conn->connect_error)
        {
            die("Connection Failed".$conn->connect_error);
        }
        else{
           // echo"Connected Successfully"."<br>";
        }

        $sql="SELECT * FROM inquerytable";
           $result=$conn->query($sql);

           if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
        echo"<div class='container'>";
        echo "<br> ID: ". $row["ID"]."<br>" ." ISSUE: ". $row["issue"];
        echo"</div>";
    }
} else {
    echo "0 results";
}


                
        
?>