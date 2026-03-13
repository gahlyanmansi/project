<html>
    <head>
        <title>Tour History</title>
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
        .image img{
            width: 100%;
        }
        .mytour{
            padding-top: 40px;
            padding-left: 150px;
            /* padding-bottom: 10px; */
            color:green;
            font-size: 24px;
            font-weight: bold;
            background-color: white;
        }
         .tableclass{
            padding-left: 150px;
             padding-right: 150px;
}
table{
      width: 100%;
    border-collapse: collapse; /* Removes double borders */
    margin: 20px 0;
    font-family: Arial, sans-serif;
    background-color: white;
    border: 2px solid lightgrey;
}
table th{
    padding: 20px;
    border: 2px solid lightgrey;
    color: black;
}
 table td{
    padding: 20px;
    border: 2px solid lightgrey;
    color: lightgray;
    font-weight: bold;
} 
.bluecolored{
    color: skyblue;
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
      margin-top: 70px;
} 
        </style>
    </head>
    <body>
         <div class="container">

         <div class="adminlogin"><span><i class="fa-solid fa-house"></i>&nbsp;&nbsp;&nbsp; &nbsp;My Profile&nbsp; &nbsp; Change Password&nbsp; &nbsp; My tour History&nbsp; &nbsp; Raised Tickets</span><span>Welcome : test@gmail.com &nbsp;/ &nbsp;log out</span></div>
         <div class="tourism"><div class="left-group"><span style="color:blue;">Tourism&nbsp; &nbsp;</span><span style="color:green;">Management&nbsp;&nbsp; System </span></div><div class="right-group"><span style="color:blue;"><i class="fa-solid fa-lock"></i>&nbsp;&nbsp;Safe And Secure</span></div></div>
         <div class="home">Home  &nbsp;&nbsp;&nbsp;&nbsp; About &nbsp;&nbsp;&nbsp;&nbsp; Tour Packages &nbsp;&nbsp;&nbsp;&nbsp;Privacy Policy&nbsp;&nbsp;&nbsp;&nbsp; Terms of use &nbsp;&nbsp;&nbsp;&nbsp;Contact us &nbsp;&nbsp;&nbsp;&nbsp;Inquery</div>
         <div class="image"><img src="tourhistory.jpg"></div>

         <div class="mytour">My Tour History</div>

<div class="tableclass">
         <table>
            <tr>
                <th>#</th>
                <th>Booking ID</th>
                <th>Package Name</th>
                <th>From</th>
                <th>To</th>
                <th>Comment</th>
                <th>Status</th>
                <th>Booking Date</th>
                <th>Action</th>
            </tr>
            <tr>
                <td>1</td>
                <td>#BK1</td>
                <td class="bluecolored">Swiss Paris Delight Premium 2020 ( Group Package)</td>
                <td>2020-07-11</td>
                <td>2020-07-18</td>
                <td>I want this Package</td>
                <td>Cancelled by you at 2024-01-30 10:48:29</td>
                <td>2024-01-16 12:08:36</td>
                <td>Cancelled</td>
            </tr>


               <tr>
                <td>2</td>
                <td>#BK2</td>
                <td class="bluecolored">Bhutan Holidays-Thimpu and Paro special</td>
                <td>2020-07-10</td>
                <td>2020-07-13</td>
                <td>There is some discount</td>
                <td>Confirmed</td>
                <td>2024-01-17 12:13:25</td>
                <td class="bluecolored">Cancel</td>
            </tr>


               <tr>
                <td>3</td>
                <td>#BK3</td>
                <td class="bluecolored">Bhutan Holidays-Thimpu and Paro special</td>
                <td>2024-02-02</td>
                <td>2024-02-08</td>
                <td>N/A</td>
                <td>Confirmed</td>
                <td>2024-01-31 07:33:27</td>
                <td class="bluecolored">Cancel</td>
            </tr>

               <tr>
                <td>4</td>
                <td>#BK4</td>
                <td class="bluecolored">Soulmate Special Bali- 7 Nights</td>
                <td>2024-01-31</td>
                <td>2024-02-05</td>
                <td>Please offer some discount</td>
                <td>Pending</td>
                <td>2024-01-31 10:51:52</td>
                <td class="bluecolored">Cancel</td>
            </tr>
         </table>
</div>
 </div>
 <div class="footer">
  <span> <i class="fa-brands fa-facebook"></i> &nbsp; <i class="fa-brands fa-twitter"></i> &nbsp;  <i class="fa-brands fa-google-plus"></i> &nbsp; <i class="fa-regular fa-circle-dot"></i> &nbsp;<i class="fa-solid fa-seal"></i> </span><br>
    <span> TMS. All Rights Reserved </span>
       </div>
    </body>
</html>