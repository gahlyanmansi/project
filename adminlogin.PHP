<html>
    <head>
        <title>TOURISM MANANGEMENT SYSTEM</title>
        <style>
        body {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  margin: 0; /* Removes default browser spacing */
  background-color: whitesmoke;
}
.login{
    width: 100%;
    background-color: lightgreen;
    border-radius: 10px;        /* Controls the roundness */
  border: 1px solid #ccc;     /* Makes the border visible */
  padding: 10px 15px;         /* Adds space inside for text */
  outline: none;          
}
input[type="text"] {
  border-radius: 10px;        /* Controls the roundness */
  border: 1px solid #ccc;     /* Makes the border visible */
  padding: 10px 15px;         /* Adds space inside for text */
  outline: none;              /* Removes the default focus outline */
}

/* Optional: Highlight the box when the user clicks it */
input[type="text"]:focus {
  border-color: #007bff;      
  box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
}

</style>
    </head>
    <body>
        <div style="background-color:white; width:250px; height:240px; padding: 10px;border: 1px solid skyblue;background-color:white;">
        <form method="POST" action="user.php">
           <span style="background-color: lightskyblue;display:block; width: auto; height:30px; line-height:30px;margin: -10px -10px 20px -10px; padding-left: 10px; "> Sign in</span><br>
<input type="text" name="login_id" placeholder="EMAIL ID"><br><br>
<input type="text" name="password" placeholder="Password"><br>
<span style="color:blue;">Password Recovery</span><br><br>
<button  type="submit" name="login" class="login">login</button>
        </form>
        </div>
    </body>
</html>