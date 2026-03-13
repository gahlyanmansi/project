<html>
    <head>
        <title>Home Page</title>
           <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <style>
        .container{
            display:flex;
            flex-direction:column;
            /* background-color: aquamarine; */
            width: 100%;
            min-height: 100vh;
        }
        .container .adminlogin
        {
            display: flex;
           background-color: skyblue;
           height: 40px;
           justify-content: space-evenly; /* horizontally */
           align-items: center; /* vertically*/
           color: white;
           /* font-weight: 10px;   */
        }
        .container .tourism{
            display: flex;
             background-color: white;
             height: 50px;
              align-items: center;
              font-weight: 30px;
              justify-content: space-between;
               font-family: Georgia, 'Times New Roman', Times, serif;
        }
          .left-group {
    display: flex;
    font-size: 20px;
    gap: 5px; 
     padding-left: 150px;
}
.right-group{
     gap: 5px; 
     padding-right: 150px;
}
        .container .home
        {
               background-color: green;
               display: flex;
               height: 40px;
               color: white;
               align-items: center;
               justify-content: flex-start;
               padding-left: 150px;
        }
     .container   .image {
    width: 100%;          /* Takes all horizontal space */
    height: 100vh;        /* Forces the height you want */
   background-image: url('travel.jpg');
     background-size: cover;      /* Fills the whole width */
    background-position: center; /* Centers the view */
    background-repeat: no-repeat;
}
     .content {
        display: flex;
    padding: 40px 150px; /* Aligns with your "Home" padding */
     background-color: white;
     flex-direction: column;
     gap: 30px;
}

.content .list {
    color: green;
    font-size: 32px;
    font-weight: bold;
    /* margin-bottom: 20px; */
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
.gangtok.moree{
    width: auto;
}
.more {
    background-color: green;
    color: white;
    padding: 10px 20px;
    border: none;
    cursor: pointer;
    font-size: 12px;
    font-weight: bold;
}
.last{
    display: flex;
    justify-content: space-evenly;
    background-color: white;
    padding: 40px;
    font-size: 24px;
    color: green;
    font-weight: bold;
}
.last .sub-text {
    color: grey;        /* Changes color to grey */
    font-size: 16px;    /* Makes it smaller */
    font-weight: bold; /* Removes the bold look from the label */
    display: block;     /* Ensures it starts on a fresh line clearly */
    margin-top: 5px;    /* Adds a tiny gap below the number */
}
.footer{
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    background-color: green;
    color:white;
    padding: 40px;
     width: 100%;
      box-sizing: border-box;
} 
        </style>
    </head>
    <body>
         <div class="container">

         <div class="adminlogin"><span><i class="fa-solid fa-house"></i>&nbsp;&nbsp;User login </span><span>Toll no. 1234-567890 &nbsp;&nbsp;Sign up/Sign In</span></div>
         <div class="tourism"><div class="left-group"><span style="color:blue;">Tourism&nbsp; &nbsp;</span><span style="color:green;">Management&nbsp;&nbsp; System </span></div><div class="right-group"><span style="color:blue;"><i class="fa-solid fa-lock"></i>&nbsp;&nbsp;Safe And Secure</span></div></div>
         <div class="home">Home  &nbsp;&nbsp;&nbsp;&nbsp; About &nbsp;&nbsp;&nbsp;&nbsp; Tour Packages &nbsp;&nbsp;&nbsp;&nbsp;Privacy Policy&nbsp;&nbsp;&nbsp;&nbsp; Terms of use &nbsp;&nbsp;&nbsp;&nbsp;Contact us &nbsp;&nbsp;&nbsp;&nbsp;Inquery</div>
         <div class="image"></div>

         <main class="content">
            <div class="list">Package List</div>
            <div class="gangtok">
                <div class="left-content">
            <img src="gangtok.jpg">
            <div class="packagedetails">
            <span class="title">Package Name : Grand week in North east - Lachung ,<br>Lachen and Gangtok</span>
        <span class="type">Package Type: Domestic Package</span>
       <span class="features"> Package location: Sikkim</span>
       <span class="features"> Features: Free breakfast, Free wi-fi.</span>
        </div></div>
      <div class="right-content"> <span>Rs.45000</span>
    <button class="btn">DETAILS</button>
    </div></div>
      

          <div class="gangtok">
                <div class="left-content">
            <img src="bali.jpg">
            <div class="packagedetails">
            <span class="title">Package Name : Soulmate Special Bali - 7 Nights</span>
        <span class="type">Package Type: Couple Package</span>
       <span class="features"> Package location: Indonesia, Bali</span>
       <span class="features"> Features: Free Pickup and drop facility, Free wi-fi, Free professional guide.</span>
        </div></div>
      <div class="right-content"> <span>Rs.50000</span>
    <button class="btn">DETAILS</button>
    </div>
        </div>


  <div class="gangtok">
                <div class="left-content">
            <img src="kerala.jpg">
            <div class="packagedetails">
            <span class="title">Package Name : Kerala A lovers Paradise - Value ,<br>Added</span>
        <span class="type">Package Type: Family Package</span>
       <span class="features"> Package location: Kerala </span>
       <span class="features"> Features: Free wi-fi, Free Pickup and drop facility.</span>
        </div></div>
      <div class="right-content"> <span>Rs.100000</span>
    <button class="btn">DETAILS</button>
    </div>
        </div>


          <div class="gangtok large-box">
                <div class="left-content">
            <img src="paris.jpg">
            <div class="packagedetails">
            <span class="title">Package Name : Swiss Paris Delight Premium 2020,<br>( Group Package)</span>
        <span class="type">Package Type: Group Package</span>
       <span class="features"> Package location: Paris and Switzerland</span>
       <span class="features"> Features: Round trip economy class airfare valid for the duration of the<br>
    holiday-Airport taxes-Accomadation for 3 nights in Paris and 3 nights in <br>
    scenic  Switzerland- Enjoy continental breakfast every morning- Enjoy 5<br>
Indian dinners in mainland Europe -Exp</span>
        </div></div>
      <div class="right-content"> <span>Rs.60000</span>
    <button class="btn">DETAILS</button>
    </div>
        </div>

       <div class="moree"><a href="packages.php"><button class="more">Viem More Packages</button></a></div>

       <div class="last">


         <div>
      <span> <i class="fa-solid fa-file fa-2x"></i> </span>
        <span>&nbsp;&nbsp;80000 <br>
          <span class="sub-text"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  Enqueries</span>
        </span>
        </div>

        <div>
         <span><i class="fa-solid fa-user fa-2x"></i></span>
        <span> &nbsp;&nbsp;1900<br>
        <span class="sub-text">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Registered User</span>
        </span>
        </div>

          
        <div>
            <span><i class="fa-solid fa-chart-area fa-2x"></i></span>
        <Span> &nbsp;&nbsp;7,00,00,000+<br>
          <span class="sub-text">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Booking</span>
        </Span>
        </div>


       </div>
         
       
         </main>

        </div>

         <div class="footer">
  <span> <i class="fa-brands fa-facebook"></i> &nbsp; <i class="fa-brands fa-twitter"></i> &nbsp;  <i class="fa-brands fa-google-plus"></i> &nbsp; <i class="fa-regular fa-circle-dot"></i> &nbsp;<i class="fa-solid fa-seal"></i> </span><br>
    <span> TMS. All Rights Reserved </span>
       </div>
    </body>
</html>