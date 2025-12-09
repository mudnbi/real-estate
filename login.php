<html dir="rtl">
    <head>
        <style>
            @font-face { font-family: 'Rabar21'; src: url('fonts/Rabar_021.ttf'); }

            body {
                font-family: 'Rabar21';
                display: flex;
                justify-content: center; 
                align-items: center;     
                height: 100vh;           
                margin: 0;
                background-color: #f4f4f4; 
            }

            form {
                text-align: center; 
                background-color: white; 
                padding: 40px;
                border-radius: 10px;
                box-shadow: 0 0 10px rgba(0,0,0,0.1); 
                border: 1px solid #ddd;
            }

            input {
                margin: 10px 0;
                padding: 5px;
            }
        </style>
    </head>

    <body>
        <form method="post" action="">
            وشەی بەکارهێنەر: <br>
            <input type="text" name="uname"/><br>
            وشەی نهێنی: <br>
            <input type="password" name="upass"/><br>
            <input type="submit" name="log" value="چوونەژوورەوە" /><br><br>
            
            <?php
            if(isset($_POST['log']))
            {
                session_start();
                include_once("db.php");
                $user_name=$_POST['uname'];
                $user_pass=$_POST['upass'];
                
                $sql1="select * from users where username='$user_name' and password='$user_pass'";
                
                $run1=mysqli_query($conn,$sql1) or die("هەڵەیە");
                $row=mysqli_num_rows($run1);
                if($row==1)
                {
                    $_SESSION['name']=$user_name;
                    header('Location:index.php');
                }
                else 
                {
                    echo "<span style='color:red;'>وشەی بەکارهێنەر یان تێپەڕ هەڵەیە.</span>";
                }
            }
            ?>
        </form>
    </body>
</html>