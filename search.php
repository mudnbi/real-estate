<?php
session_start();
if(!isset($_SESSION['name'])) {
    header("Location:login.php");
    exit();
}
?>

<html dir="rtl">
    <head>
        <style>
            @font-face { font-family: 'Rabar21'; src: url('fonts/Rabar_021.ttf'); }
            
            body {
                font-family: 'Rabar21';
                text-align: center; 
                margin-top: 50px;
            }

            table {
                margin: 20px auto; 
                border-collapse: collapse;
                width: 90%;
            }
            
            th, td {
                border: 1px solid black;
                padding: 8px;
            }

            input { padding: 5px; margin: 5px; }
        </style>
    </head>
    <body>

        <p>بەخێربێیت، <?php echo $_SESSION['name']; ?></p>
        <a href="index.php">گەڕانەوە</a> | <a href="logout.php" >دەرچوون</a>
        <br><br>

        <form action="" method="post">
            <input type="text" name="searchkey" placeholder="جۆری موڵك بنووسە..." required>
            <input type="submit" name="search" value="گه‌ڕان">
        </form>

        <?php
        if(isset($_POST['search']))
        {
            $searchkey = $_POST['searchkey'];
            include("db.php");
            
            $sql="SELECT * FROM mulkakan where jorymulk ='$searchkey'";
            $result=mysqli_query($conn,$sql) or die("هەڵەیەک ڕوویدا.");
        ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>خاوەن</th>
                    <th>جۆر</th>
                    <th>ناونیشان</th>
                    <th>ڕووبەر</th>
                    <th>ژوور</th>
                    <th>کەلوپەل</th>
                    <th>نرخ</th>
                    <th>مۆبایل</th>
                    <th>دەستکاری</th>
                    <th>سڕینەوە</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while($test = mysqli_fetch_array($result))
                {
                    $id = $test['ID'];    
                    echo "<tr>";    
                    echo "<td>" .$test['ID']."</td>";
                    echo "<td>" .$test['xawanmulk']."</td>";
                    echo "<td>". $test['jorymulk']. "</td>";
                    echo "<td>". $test['nawnishan']. "</td>";
                    echo "<td>". $test['rwbar']. "</td>";
                    echo "<td>". $test['zhwryxawtn']. "</td>";
                    echo "<td>". $test['kalwpal']. "</td>";
                    echo "<td>". $test['nrx']. "</td>";
                    echo "<td>". $test['mobile']. "</td>";    
                    
                    echo "<td><a href='view.php?sendid=$id'>دەستکاری</a></td>";
                    echo "<td><a href='del.php?sendid=$id'>سڕینەوە</a></td>";
                    echo "</tr>";
                }
                mysqli_close($conn);
                ?>
            </tbody>
        </table>

        <?php
        }
        ?>

    </body>
</html>