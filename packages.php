<html>
    <head>
        <title>Packages</title>
        <style>
            .content{
                display: flex;
                flex-direction: column;
                justify-content: center;
                background-color: white;
                align-items: center;
                gap: 30px;
            }

        .gangtok{
       border: 3px solid lightgrey;
       height: 200px;
       width: 1100px;
       display: flex;
       justify-content: space-between;
}
.gangtok.large-box {
    height: auto;       /* Allows the box to expand */
    min-height: 250px;  /* Minimum height so it stays consistent */
    /* padding: 20px 0;    Adds some breathing room at top and bottom */
}
.gangtok.large-box img{
    margin-top: -100px;
}
.gangtok img {
    width: 250px;
    height: 150px;
    margin-top: -50px;
   padding-left: 10px;
} 
.packagedetails {
    display: flex;
    flex-direction: column;  /* This stacks the spans vertically */
    gap: 10px;               /* This creates the space between the two spans */
    justify-content: center;
    padding-left: 30px;
}
.left-content {
    display: flex;
    align-items: center;
    gap: 20px;
}
.packagedetails .title {
    color: green;
    font-weight: bold;
    font-size: 25px;
}

.packagedetails .type {
    color: black;
    font-weight: bold;
    font-size: 20px;
}
.packagedetails .features {
    color: grey;
    font-weight: bold;
    font-size: 15px;
}
 .right-content {
    display: flex;
    flex-direction: column;
    align-items: flex-end; /* Aligns text to the right */
    gap: 10px;
    justify-content: center;
    color: grey;
    font-weight: bold;
    font-size: 20px;
    padding-right: 50px;
}
.btn {
    background-color: green;
    color: white;
    padding: 10px 20px;
    border: none;
    cursor: pointer;
    font-size: 12px;
    font-weight: bold;
}
.btn a{
    text-decoration: none;
    color: white;
}
.header{
    display: flex;
    justify-content: center;
    align-items: center;
}
</style>
    </head>
    <body>
        <main class="content">

        <h1 class="header" style="background-color: green;padding:30px;width:100%;color:white;"> More of Our Packages</h1>
        <form method="POST" action="details.php" enctype="multipart/form-data">

               <div class="gangtok">
                <div class="left-content">
            <img src="gangtok.jpg" name="image">
            <div class="packagedetails">
                <span class="title">Package Name : Grand week in North east - Lachung ,<br>Lachen and Gangtok
            <input type="hidden"  name="packagetitle" value="Package Name : Grand week in North east - Lachung ,<br>Lachen and Gangtok"></span>
        <span class="type" >Package Type: Domestic Package
        <input type="hidden" name="packagetype" value="Package Type: Domestic Package"></span>
       <span class="features"> Package location: Sikkim
       <input type="hidden" name="packagelocation" value="Package location: Sikkim"></span>
       <span class="features"> Features: Free breakfast, Free wi-fi.
       <input type="hidden" name="packagefeatures" value="Features: Free breakfast, Free wi-fi."></span>
        </div></div>
      <div class="right-content"> <span>Rs.45000
      <input type="hidden" name="packageprice" value="Rs.45000"></span>
    <button class="btn" name="submit">DETAILS</button>
    </div></div>
      </form>


      <form method="POST" action="details.php" enctype="multipart/form-data">
          <div class="gangtok">
                <div class="left-content">
            <img src="bali.jpg" name="image">
            <div class="packagedetails">
            <span class="title">Package Name : Soulmate Special Bali - 7 Nights
            <input type="hidden"  name="packagetitle" value="Package Name : Soulmate Special Bali - 7 Nights"></span>
        <span class="type">Package Type: Couple Package
        <input type="hidden" name="packagetype" value="Package Type: Couple Package"></span>
       <span class="features"> Package location: Indonesia, Bali
         <input type="hidden" name="packagelocation" value="Package location: Indonesia, Bali"></span>
       <span class="features"> Features: Free Pickup and drop facility, Free wi-fi, Free professional guide.
          <input type="hidden" name="packagefeatures" value="Features:  Free Pickup and drop facility, Free wi-fi, Free professional guide."></span>
        </div></div>
      <div class="right-content"> <span>Rs.50000
           <input type="hidden" name="packageprice" value="Rs.50000"></span>
    <button class="btn" name="submit">DETAILS</button>
    </div>
        </div>
</form>


      <form method="POST" action="details.php" enctype="multipart/form-data">
         <div class="gangtok">
                <div class="left-content" name="image">
            <img src="kerala.jpg">
            <div class="packagedetails">
            <span class="title">Package Name : Kerala A lovers Paradise - Value ,<br>Added
            <input type="hidden"  name="packagetitle" value="Package Name :  Kerala A lovers Paradise - Value "></span>
        <span class="type">Package Type: Family Package
        <input type="hidden" name="packagetype" value="Package Type: Couple Package"></span>
       <span class="features"> Package location: Kerala 
         <input type="hidden" name="packagelocation" value="Package location: Indonesia, Bali"></span>
       <span class="features"> Features: Free wi-fi, Free Pickup and drop facility.
          <input type="hidden" name="packagefeatures" value="Features: Free wi-fi, Free Pickup and drop facility."></span>
        </div></div>
      <div class="right-content"> <span>Rs.100000
          <input type="hidden" name="packageprice" value="Rs.100000"></span>
    <button class="btn" name="submit">DETAILS</button>
    </div>
        </div>
        </form>

        
         <form method="POST" action="details.php" enctype="multipart/form-data">
          <div class="gangtok large-box">
                <div class="left-content">
            <img src="paris.jpg" name="image">
            <div class="packagedetails">
            <span class="title">Package Name : Swiss Paris Delight Premium 2020,<br>( Group Package)
            <input type="hidden"  name="packagetitle" value="Package Name : Swiss Paris Delight Premium 2020,<br>( Group Package)  "></span>
        <span class="type">Package Type: Group Package
         <input type="hidden" name="packagetype" value="Package Type: Group Package"></span>    
       <span class="features"> Package location: Paris and Switzerland
         <input type="hidden" name="packagelocation" value="Package location: Paris and Switzerland"></span>
       <span class="features"> Features: Round trip economy class airfare valid for the duration of the<br>
    holiday-Airport taxes-Accomadation for 3 nights in Paris and 3 nights in <br>
    scenic  Switzerland- Enjoy continental breakfast every morning- Enjoy 5<br>
Indian dinners in mainland Europe -Exp
          <input type="hidden" name="packagefeatures" value="Features:  Round trip economy class airfare valid for the duration of the<br>
    holiday-Airport taxes-Accomadation for 3 nights in Paris and 3 nights in <br>
    scenic  Switzerland- Enjoy continental breakfast every morning- Enjoy 5<br>
Indian dinners in mainland Europe -Exp"></span>
        </div></div>
      <div class="right-content"> <span>Rs.60000
        <input type="hidden" name="packageprice" value="Rs.60000"></span>
    <button class="btn" name="submit">DETAILS</button>
    </div>
        </div>
        </form>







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

           $sql="SELECT * FROM PACKAGETABLE";
           $result=$conn->query($sql);

           if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {

      $title    = $row['packagetitle']; 
        $type     = $row['packagetype'];
        $location = $row['packagelocation'];
        $features = $row['packagefeatures'];
        $price    = $row['packageprice'];
        $file_name = $row['packageimage'];


      echo"<div class='gangtok'>";
                  echo"<div class='left-content' name='image'>";
              echo"<img src='uploads/".$file_name."' alt='package-image'>";
              echo"<div class='packagedetails'>";
        echo" <span class='title'>"."Package Name : ". htmlspecialchars($title)."</span>";
          echo"<span class='type'>"."Package Type:" .htmlspecialchars($type)."</span>";
          echo"<span class='features'>"."Package Location:". htmlspecialchars($location)."</span>";
           echo"<span class='features'>"."Package Features:".htmlspecialchars($features)."</span>";
            echo "</div>";
        echo "</div>";
            echo "<div class='right-content'>";
             echo "<span>" . htmlspecialchars($price) . "</span>";
               echo "<button class='btn' name='submit'>DETAILS</button>";
            echo"</div>";
         echo"</div>";

      //  echo "<br> TITLE: ". $row["packagetitle"]."<br>" ." TYPE: ". $row["packagetype"]."<br>" ." LOCATION: ". $row["packagelocation"]."<br>" ." FEATURES: ". $row["packagefeatures"]."<br>" ." PRICE: ". $row["packageprice"];
        
      
    }
} else {
    echo "0 results";
}       
                
    //         echo"<form method='POST' action='details.php' enctype='multipart/form-data'>";
    //       echo"<div class='gangtok'>";
    //              echo"<div class='left-content' name='image'>";
    //          echo"<img src='bal.jpg' alt='package-image'>";
    //          echo"<div class='packagedetails'>";
    //          echo" <span class='title'>"."Package Name : ". htmlspecialchars($packagetitle)."</span>";
    //           echo"<input type='hidden'  name='packagetitle' value='". htmlspecialchars($packagetitle)."'>";
    //       echo"<span class='type'>"."Package Type:" .htmlspecialchars($packagetype)."</span>";
    //      echo"<input type='hidden' name='packagetype' value='" .htmlspecialchars($packagetype)."'>";
    //      echo"<span class='features'>"."Package Location:". htmlspecialchars($packagelocation)."</span>";
    //        echo"<input type='hidden' name='packagelocation' value='". htmlspecialchars($packagelocation)."'>";
    //      echo"<span class='features'>"."Package Features:".htmlspecialchars($packagefeatures)."</span>";
    //         echo"<input type='hidden' name='packagefeatures' value='".htmlspecialchars($packagefeatures)."'>";
    
    //   echo "</div>";
    //    echo "</div>";
    
         
    //    echo "<div class='right-content'>";
    //          echo "<span>" . htmlspecialchars($packageprice) . "</span>";
    //           echo"<input type='hidden' name='packageprice' value='" . htmlspecialchars($packageprice) . "'>";
    //          echo "<button class='btn' name='submit'>DETAILS</button>";
    //      echo"</form>";



                //              echo "<form method='POST' action='' style='margin:0;'>";
                //     echo "<input type='hidden' name='package_index' value='$index'>";
                //     echo "<button class='btn' name='remove_now' style='background-color:red; margin-top:5px;'>REMOVE</button>";
                // echo "</form>";




    //    echo"</div>";
    //      echo"</div>";
            



        //         // ADDING THE REMOVE BUTTON HERE
        //         echo "<button type='submit' name='remove_package' value='$key' form='remove_form_$key' class='btn' style='background-color:red; margin-top:5px;'>REMOVE</button>";
        //     echo "</div>";
        // echo "</div>";
        // echo "</form>";

        // // Hidden form for the Remove action
        // echo "<form id='remove_form_$key' method='POST' action='' style='display:none;'>";
        // echo "<input type='hidden' name='package_index' value='$key'>";
        // echo "<input type='hidden' name='remove_now' value='1'>";
        // echo "</form>";



 
     
?>


   </main>
    </body>
</html>