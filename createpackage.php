<html>
    <head>
        <title>Create Package</title>
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        
        <style>
            body {
               margin: 0;
               padding: 0;
}
            .container{
                display: flex;
                background-color: antiquewhite;
                width: 100vw ;
                height: 100vh;
            } 
            .menu{
                display: flex;
                flex-direction: column; /* Stack items vertically */
                width: 250px;
                /* height: 900px; */
                background-color: #2c3e50;
                color: white;
                padding: 20px;
            }
               .menu p{
                display: flex;
                justify-content: center;
            }
            .menu a {
  color: white;
  padding: 10px 0;
  text-decoration: none;
  border-bottom: 1px solid #34495e;
}
.menu a:hover{
    background-color: #34495e;;
}
.content{
    display: flex;
     flex: 1;
    flex-direction: column;
    /* flex-wrap: wrap; */
    background-color: lightgrey;
    /* align-content: flex-start; /* this dec the space b/w box and pulls them to upward */
    /* gap: 10px ; */ 
    padding: 0px;
}
.content .top-header {
    display: flex;
    flex-wrap: wrap;
    margin-left: 0px;
    margin-top: -10px;
    font-weight: bold;
    /* gap: 10px; */
    /* width: 100%; */
}
.content .tourism{
    min-height: 15px;
    margin-left: -180px;
    width: 550px;
     border: 10px solid  white;
    background-color: lightgreen;
}
.content .user{
   min-height: 15px;
    margin-left: 20px;
    border: 10px solid white;
    width: 170px;
    background-color: lightskyblue;
}
.content .home{
    min-height: 10px;
    margin-left: -15px;
    width: 100%;
     border: 10px solid lightgrey;
    background-color: white;
    justify-content: flex-start;
}
 .content div{
                display: flex;
               margin: 0px;
                padding: 20px;
                /* text-align: center; */
                /* font-size: 30px; */
                 justify-content: center;  
                  align-items: center; /*keep it in center vertically */
            } 
            .content .createpackage{
                background-color: white;
                 flex: 1; 
                /*width: 100%;
                display: flex;
              align-items: flex-start; /* Optional: puts text at the top of the white box */
              justify-content: flex-start;
              padding: 20px;
              margin-top: -20px;
              flex-direction: column;
              margin-left: 20px;
              gap: 10px;
            } 
            .createpackage form{
                  display: grid;
                  grid-template-columns: 180px 550px; /* Column 1: Labels, Column 2: Inputs */
                  row-gap: 15px;                      /* Equal vertical distance between rows */
                  align-items: center;  
                  margin-left: 100px; 
            }
  .createpackage label {
    font-weight: bold;
    color: #555;
}

.createpackage input[type="text"] {
    width: 100%;       /* Fills the 550px column */
    height: 30px;
    padding: 8px;
    border: 1px solid lightgrey;
    box-sizing: border-box;
}
.createpackage input[type="submit"],.createpackage input[type="reset"]
{
 width: auto;
 height: auto;
 padding: 5 10px;
 outline: none;
 border: none;
}
.createpackage input[type="submit"]{
    background-color: lightskyblue;
}
.button-row {
    display: flex;
    gap: 5px;      /* Space between Create and Reset buttons */
    justify-content: flex-start;
}
.createpackage form div {
    display: flex;
    justify-content: flex-start;
    width: 100%;
    padding: 0; /* Remove the 20px padding from the general 'div' rule */
}
.createpackage .right{
    background-color:  white;
    margin-top: auto;
    display: flex;
    justify-content: center;
    width: 100%;
    border: 10px solid lightgrey;
    height: 15px;
    margin-bottom: 0px;
}
.createpackage p {
    color: lightskyblue; 
    font-size: 25px;
    margin-top: 0;
    align-self: flex-start; /* THIS PUSHES IT TO THE LEFT */
    width: 100%;           /* ENSURES IT TAKES FULL WIDTH */
    text-align: left;      /* ALIGNS TEXT TO THE START */
}
</style>
</head>
<body>
  <div class="container">

             <nav class="menu">
                <p><i class="fa-solid fa-bars fa-2x"></i></p>
                <a href="admindashboard.php"><i class="fa-solid fa-chart-bar"></i>&nbsp;&nbsp;Dashboard</a>
                <a href="createpackage.php"><i class="fa-regular fa-envelope"></i>&nbsp;&nbsp;Manage Packages</a>
                 <a href="user.php"><i class="fa-regular fa-handshake"></i>&nbsp;&nbsp;Manage Users</a>
                 <a href="tourhistory.php"><i class="fa-solid fa-box"></i>&nbsp;&nbsp;Manage Bookings</a>
                 <a href="inqueries.php"><i class="fa-regular fa-calendar"></i>&nbsp;&nbsp;Manage Issues</a>
                   <a href="inqueries.php"><i class="fa-regular fa-file"></i>&nbsp;&nbsp;Manage Enquries</a>
                     <a href="admindashboard.php"><i class="fa-solid fa-list"></i>&nbsp;&nbsp;Manage Pages</a>
            </nav>

               <main class="content">

               <div class="top-header">
                <div class="tourism">TOURISM MANAGEMENT SYSTEM</div>
                <div class="user"><i class="fa-solid fa-circle-user fa-2x"></i>Hi Administrator</div>
                <div class="home"><span style="color:lightskyblue;">Home</span> &nbsp;>&nbsp; <span style="color:pink;">Create Package</span></div>
                </div>

                <div class="createpackage">
                    <p style="color: lightskyblue; font-size:25px;margin-top:-10px;">Create Package</p>
                    <form style="margin-top:-40px;" method="POST" action="#"  enctype="multipart/form-data">
                    <label>Package Name</label><input type="text" Placeholder="Create Package" name="packagetitle" >
                    <label>Package Type</label><input type="text" Placeholder="Package Type e.g.Family Package/Couple Package" name="packagetype">
                     <label>Package Location</label><input type="text"  Placeholder="Package Location" name="packagelocation">
                      <label>Package Price</label><input type="text"  Placeholder="Package Price in USD" name="packageprice">
                      <label> Package Features</label><input type="text"  Placeholder="Package Features e.g. free pickup,drop facility" name="packagefeatures">
                        <label>Package Details</label><textarea placeholder="Enter here" name="packagedetails"></textarea>
                        <label>Package Image</label><div><input type="file" name="file"></div>
                        <label></label><div class="button-row"><input type="submit" value="Create" name="create"><input type="reset" value="Reset"></div>
                         </form>

                         <div class="right">
                            All Right Reserved | <span style="color:lightskyblue">TMS</span>
                         </div>
                </div>
                </main>
                <?php

                $servername="localhost";
       $username="root";
       $password="";
       $database="PACKAGE";
       $conn= new mysqli($servername,$username,$password,$database);
       if($conn->connect_error)
        {
            die("Connection Failed".$conn->connect_error);
        }
        else{
        // echo"Connected Successfully"."<br>";
        }

 if(isset($_POST['create']))
            {
                $title=$_POST['packagetitle'];
                $type=$_POST['packagetype'];
                $location=$_POST['packagelocation'];
                $features=$_POST['packagefeatures'];
                $price=$_POST['packageprice'];

                $file_name=$_FILES['file']['name'];
                 $temp_name=$_FILES['file']['tmp_name'];
                // $fileType = pathinfo($file_name,PATHINFO_EXTENSION);
                 $folder="uploads/".$file_name;
                 move_uploaded_file($temp_name,$folder);
               


                $sql="INSERT INTO PACKAGETABLE(packagetitle,packagetype,packagelocation,packagefeatures,packageprice,packageimage) VALUES('$title','$type','$location','$features','$price','$file_name')";
                $result=$conn->query($sql);
                if($conn->query($sql)===TRUE)
                    {
                       // echo"New Record";
                    }
                    else{
                       // echo"error".$sql."<br>".$conn->error;
                    }

            }

                ?>

</div>
</body>
</html>