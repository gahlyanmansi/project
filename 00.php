<html>

<head>
<style> 
.row1{
                display: grid;
                grid-template-columns: repeat(4,1fr);
                 border: 1px solid red;
       
            }
             .row2{
                display: grid;
                grid-template-columns: repeat(3,1fr);
            }
            .row1 div, .row2 div{
                 border: 1px solid red;
        padding:20px;
        text-align: center;
            }
            </style>
            </head>
            <body>
 <div class="row2">
            <div>1</div>
            <div>2</div>
            <div>3</div>
            </div>

            <div class="row2">
            <div>4</div>
            <div>5</div>
            <div>6</div>
            </div>

            <div class="row1">
            <div>7</div>
            <div>8</div>
            <div>9</div>
            <div>10</div>
            </div>
</body>
            </html>