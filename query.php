<html>
    <head>
        <title>Query</title><style>
        body{
            background-color:whitesmoke;
             padding: 20px;
        }
        div{
            background-color: white;
            padding: 20px;
        }
        form{
            display: flex;
            gap: 20px;
            flex-direction: column;
        }
        textarea {
    width: 100%;      /* Makes it span the width of its container */
    height: 200px;    /* Sets a specific height */
    padding: 10px;    /* Adds space inside so text doesn't touch the edges */
    box-sizing: border-box; /* Ensures padding doesn't break the width */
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
        </style>
        
<script>
    function showSuccess() {
        // 1. Show the message
        document.getElementById('msg').style.display = 'block';
        
        // 2. Clear the textarea (optional but helpful)
        document.getElementById('queryText').value = '';
        
        // Note: Use 'type="button"' to prevent the page from refreshing 
        // before the user can see your message.
    }
</script>

    </head>
    <body>
        <div>
            <form id="queryForm" method="POST" action="#">
             <span> <textarea placeholder="Type your query here" name="query"></textarea></span>
             <span>    <button class="btn" name="submit" onclick="showSuccess()">submit</button></span>
            </form>

             <p id="msg" style="display:none; color:green; margin-top:10px;">
        Message sent successfully!
    </p>

        </div>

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
          //  echo"Connected Successfully";
        }

        if(isset($_POST['submit']))
            {
                $issue=$_POST['query'];
                $sql="INSERT INTO inquerytable(ISSUE) VALUES('$issue')";
                $result=$conn->query($sql);
                // if($conn->query($sql)===TRUE)
                //     {
                //        // echo"New Record";
                //     }
                //     else{
                //        // echo"error".$sql."<br>".$conn->error;
                //     }

            }
           $conn->close();
       ?>
     
     

    </body>
</html>