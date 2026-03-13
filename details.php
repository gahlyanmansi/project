<html>
    <head>
        <title>DETAILS</title>
<style>
                    .content{
                display: flex;
                flex-direction: row;
                justify-content: center;
                background-color: white;
                align-items: center;
                gap: 20px;
                padding: 5px;
            }

        .gangtok{
       border: 3px solid lightgrey;
       height: 500px;
       width: 800px;
       display: flex;
       justify-content: center;
       padding:20px;
       padding-top: 50px;
}
.gangtok img {
    width: 250px;
    height: 250px;
    margin-top: -50px;
   padding-left: 10px;
} 
.packagedetails {
    display: flex;
    flex-direction: column;  /* This stacks the spans vertically */
    gap: 15px;               /* This creates the space between the two spans */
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
.buttons{
    display: flex;
    flex-direction: row;
    gap: 70px;
}
 .btn {
    background-color: green;
    color: white;
    padding: 10px 20px;
    border: none;
    cursor: pointer;
    font-size: 20px;
    font-weight: bold;
}
.header{
    display: flex;
    align-items: center;
}
</style>

    </head>
    <body>
        <?php
           $packagetitle=$_POST['packagetitle'];
             $packagetype=$_POST['packagetype'];
              $packagelocation=$_POST['packagelocation'];
               $packagefeatures=$_POST['packagefeatures'];
                $packageprice=$_POST['packageprice'];
                // $file_name=$_FILES['photo']['name'];

?>
   <h1 class="header" style="background-color: green;padding:30px;width:100%;color:white;"> Enjoy your holidays with us</h1>
    <main class="content">
          <div class="gangtok">
                <div class="left-content">

            <div class="packagedetails">
            <img src="mansii/<?php echo $file_name; ?>">
                          
            <span class="title"><?php echo $packagetitle ?></span>
        <span class="type"><?php echo $packagetype ?></span>
       <span class="features"><?php echo $packagelocation ?></span>
       <span class="features"><?php echo $packagefeatures ?></span>
       <span><?php echo $packageprice ?></span>
       <div class="buttons">
        <a href="confirm.php"><button class="btn">CONFIRM BOOKING</button></a>
          <a href="query.php"><button class="btn" style="background-color:red;">SEND THE QUERY</button></a>
         </div>

     </div></div>
    </div>
    </main>


</body>
</html>