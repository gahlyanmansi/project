<html>
    <head>
        <title>Registration</title>
        <style>
            body
            {
                width: 100%;
                display: flex;
                justify-content: center;
                /* align-items: center; */
                 background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                url('travel.jpg');
                background-repeat: no-repeat;
                 background-size: cover;
             }
            .content{
                display: flex;
                flex-direction: column;
                background-color: white;
                height: 420px;
                width: 400px;
                padding: 20px;
}
            .content.footer{
                flex-direction: row;
            }
            .footer a{
                text-decoration: none;
            }
            input[type=text],input[type=number],input[type=password]{
                width:100%;
                border:3px solid lightgrey;
                color: lightgrey;
                font-weight: bold;
                padding: 10px;
            }
            input[type=submit]{
                background-color: green;
                font-weight: bold;
                padding: 15px;
                color: white;
                width: 100%;
                border: none;
                font-size: 15px;
            }
        </style>
    </head>
    <body>
        <div class="content">
        <form method="POST" action="user.php">
            <h2 style="color:green;">Create your account</h2>
            <input type="text" name="name" placeholder="Full Name"><br><br>
            <input type="number" name="mobile" placeholder="Mobile No."><br><br>
            <input type="text" name="email" placeholder="E-mail Id"><br><br>
            <input type="password" name="password" placeholder="Password"><br><br>
            <input type="submit" name="user" value="CREATE ACCOUNT"><br><br>
        </form>
        <div class="footer">
       <span style="color:lightgrey;">By logging in ,you agree to our</span>  <span style="color:green;">Terms and Condition</span><span style="color:lightgrey;"> and</span> <span style="color:green;">Privacy Policy</span> <span style="color:lightgrey;">Already have an account just</span> <a href="adminlogin.php"><span style="color:red; font-size:20px;font-weight:bold;">&nbsp;log in</span></a>
       </div>
     </div>
    </body>
</html>