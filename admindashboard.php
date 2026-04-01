<html>
    <head>
        <title>Admin Dashboard</title>
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
       
        <style>
            .container{
                display: flex;
                background-color: antiquewhite;
                width: 100vw ;
                height: 200vh;
               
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
    flex-direction: row;
    flex-wrap: wrap;
    background-color: lightgrey;
    align-content: flex-start; /* this dec the space b/w box and pulls them to upward */
    gap: 10px ;
    padding: 10px;
}
.content .tourism{
    height: 15px;
    width: 550px;
     border: 10px solid  white;
    background-color: lightgreen;
}
.content .user{
    height: 15px;
    margin-left: 20px;
    border: 10px solid white;
    width: 170px;
    background-color: skyblue;
}
.content .home{
    height: 10px;
    width: 100%;
     border: 10px solid lightgrey;
    background-color: white;
    color: lightblue;
    justify-content: flex-start;
}
            .content div{
                display: flex;
                /* background-color: palegreen;
                width: 100px;
                height:150px; */
                margin: 0px;
                padding: 20px;
                /* text-align: center; */
                /* font-size: 30px; */
                 justify-content: center;  
                  align-items: center; /*keep it in center vertically */
            } 

            .row-box {
    height: 100px;
    background-color: yellow;
    /* border: 1px solid #333; */
    display: flex;
    justify-content: center;
    align-items: center;
    box-sizing: border-box;
    flex-direction: column;
     width: 100px;
     height:140px;
}

/* 3 boxes per row (100 / 3 = 33.33%) */
/* We subtract a bit for the 'gap' */
.three-per-row {
    flex: 0 0 calc(33.33% - 10px);
}

/* 4 boxes per row (100 / 4 = 25%) */
.four-per-row {
    flex: 0 0 calc(25% - 10px);
}
.row-box a{
    display: flex;
    flex-direction: column;  /* Stacks items vertically */
    justify-content: center;
    align-items: center;
    width: 100%;             /* Fills the whole box width */
    height: 100%;            /* Fills the whole box height */
    text-decoration: none;   /* Removes the blue underline */
    color: black;            /* Ensures text is white like the icons */
    /* gap: 5px;   */
}
 .right{
    background-color:  antiquewhite;
    margin-top: auto;
    display: flex;
    justify-content: center;
    width: 100%;
    border: 10px solid lightgrey;
    height: 15px;
    margin-bottom: 0px;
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
                <div class="tourism">TOURISM MANAGEMENT SYSTEM</div>
                <div class="user"><i class="fa-solid fa-circle-user fa-2x"></i>Hi Administrator</div>
                <div class="home">Home</div>
            <div class="row-box three-per-row" style="background-color: #FF6B6B ;"><a href="user.php"><span>  <i class="fa-solid fa-user fa-2x"></i></span><span>User</span> <span style="font-size: 25px; font-weight: bold;">7</span> </a></div>
            <div class="row-box three-per-row" style="background-color: yellowgreen;"><a href="inqueries.php"><span><i class="fa-solid fa-folder-open fa-2x"></i></span><span>Issue Raised  </span> <span style="font-size: 25px; font-weight: bold;">4</span></a> </div>
            <div class="row-box three-per-row" style="background-color:  #FFBF00;"><a href="packages.php"><span><i class="fa-solid fa-briefcase fa-2x"></i></span><span>Total packages</span> <span style="font-size: 25px; font-weight: bold;">9</span></a> </div>

            <div class="row-box three-per-row" style="background-color: lightskyblue;"><a href="inqueries.php"><span><i class="fa-solid fa-folder-open fa-2x"></i></span><span>Inqueries</span> <span style="font-size: 25px; font-weight: bold;">3</span></a> </div>
            <div class="row-box three-per-row" style="background-color: #FF6B6B ;"><a href="inqueries.php"><span><i class="fa-solid fa-folder-open fa-2x"></i></span><span>New Inqueries </span> <span style="font-size: 25px; font-weight: bold;">1</span></a></div>
            <div class="row-box three-per-row" style="background-color: yellowgreen;"><a href="inqueries.php"><span><i class="fa-solid fa-folder-open fa-2x"></i></span><span>Read Inqueries</span> <span style="font-size: 25px; font-weight: bold;">2</span> </a></div>

            <div class="row-box four-per-row" style="background-color: lightskyblue;"><a href="tourhistory.php"><span><i class="fa-solid fa-book fa-2x"></i></span><span>Booking </span> <span style="font-size: 25px; font-weight: bold;">6</span></a></div>
            <div class="row-box four-per-row" style="background-color: #FFBF00;"><a href="booking.php"><span><i class="fa-solid fa-book fa-2x"></i></span><span>New Booking</span> <span style="font-size: 25px; font-weight: bold;">1</span> </a></div>
            <div class="row-box four-per-row" style="background-color: #FF6B6B ;"><a href="booking.php"><span><i class="fa-solid fa-book fa-2x"></i></span><span>Cancelled Booking </span> <span style="font-size: 25px; font-weight: bold;">2</span></a></div>
            <div class="row-box four-per-row" style="background-color: yellowgreen;"><a href="booking.php"><span><i class="fa-solid fa-book fa-2x"></i></span><span>Confirmed Booking </span> <span style="font-size: 25px; font-weight: bold;">3</span></a></div>

                 <div class="right">
                            All Right Reserved | <span style="color:lightskyblue">TMS</span>
                         </div>
        </main>

        </div>
    </body>
</html>
