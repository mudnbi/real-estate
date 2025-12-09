<html dir="rtl">
    <head>
        <style>
            @font-face { font-family: 'Rabar21'; src: url('fonts/Rabar_021.ttf'); }

            body {
                font-family: 'Rabar21';
                display: flex;
                justify-content: center; 
                align-items: flex-start; 
                min-height: 100vh;
                margin: 0;
                padding: 20px; 
                box-sizing: border-box;
            }

            .container {
                text-align: center;
                border: 1px solid #ccc;
                padding: 20px;
                width: 100%;
                max-width: 1000px;         }

            table {
                width: 100%;
                border-collapse: collapse; 
                margin-top: 20px;
                margin-bottom: 20px;
            }

            th, td {
                border: 1px solid #ccc;
                padding: 10px;
                text-align: center;
                font-size: 14px;
            }

            th {
                background-color: #f0f0f0;
                font-weight: bold;
            }

            a {
                text-decoration: none;
                color: #007bff;
            }
            a:hover {
                text-decoration: underline;
                color: #0056b3;
            }

            .header-info {
                margin-bottom: 20px;
                line-height: 1.8;
            }
        </style>
    </head>

    <body>
        <div class="container">

        <?php
        session_start();

        if(isset($_SESSION['name']))
        {
            echo "<div class='header-info'>";
            echo "بەخێربێیت، <b>" . $_SESSION['name'] . "</b><br>";
            echo "<a href='logout.php' style='color:red;'>[ کلیک بکە بۆ دەرچوون ]</a>";
            echo "</div>";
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
                        <th colspan="2">کردارەکان</th>
                    </tr>
                </thead>
                <tbody>

                <?php
                include("db.php");

                $sql="SELECT * FROM mulkakan";
                $result=mysqli_query($conn,$sql) or die("هەڵەیەک ڕوویدا.");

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
                    
                    echo "<td> <a href ='view.php?sendid=$id'>دەستکاری</a></td>";
                    echo "<td> <a href ='del.php?sendid=$id' style='color:red'>سڕینەوە</a></td>";
                                        
                    echo "</tr>";
                }
                mysqli_close($conn);
                ?>
                </tbody>
            </table>

            <div style="margin-top: 20px;">
                <a href='insert.php' style="font-weight:bold; margin-left:15px;">[ زیادکردنی موڵکی نوێ ]</a>
                <a href='search.php' style="font-weight:bold;">[ گەڕان ]</a>
            </div>

        <?php
        }
        else
        {
            header("Location:login.php");
        }
        ?>

        </div> 
    </body>
</html>