<html dir="rtl">
<head>
    <style>
        @font-face { font-family: 'Rabar21'; src: url('fonts/Rabar_021.ttf'); }

        body {
            font-family: 'Rabar21';
            display: flex;           
            justify-content: center; 
            align-items: center;     
            min-height: 100vh;       
            margin: 0;
        }

        form {
            text-align: center;      
            border: 1px solid #ccc;  
            padding: 30px;           
            width: 300px;            
        }

        input[type="text"], 
        input[type="number"], 
        input[type="tel"], 
        select {
            width: 100%;             
            padding: 8px;
            margin-bottom: 15px;     
            box-sizing: border-box;
        }
        
        input[type="submit"] {
            padding: 8px 15px;
            cursor: pointer;
            margin: 5px;
        }
    </style>
</head>
<body>

    <form method="post" action="">

        <label>ناوی خاوەن موڵک:</label><br>
        <input type="text" name="xawanmulk" required />

        <label>جۆری موڵک:</label><br>
        <select name="jorymulk">
            <option value="زەوی">زەوی</option>
            <option value="خانوو">خانوو</option>
            <option value="دوکان">دوکان</option>
            <option value="شوقە">شوقە</option>
        </select>

        <label>ناونیشان:</label><br>
        <input type="text" name="nawnishan" required />

        <label>ڕووبەر (مەتر دووجا):</label><br>
        <input type="number" name="rwbar" required />

        <label>ژووری خەوتن:</label><br>
        <select name="zhwryxawtn">
            <option value="نییە">نییە</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
        </select>

        <br>
        <label>کەلوپەل:</label><br>
        بەڵێ <input type="radio" name="kalwpal" value="بەڵێ" checked />
        نەخێر <input type="radio" name="kalwpal" value="نەخێر"/> 
        <br><br>

        <label>نرخ (دۆلار):</label><br>
        <input type="number" name="nrx" required />

        <label>مۆبایل:</label><br>
        <input type="tel" name="mobile" required />

        <br>
        <input type="submit" name="show" value="نیشاندانی خشتە" />
        <input type="submit" name="submit" value="زیادکردن" />

        <?php
        if (isset($_POST['submit']))
        {      
            include_once 'db.php';

            $xawanmulk = $_POST['xawanmulk'];
            $jorymulk = $_POST['jorymulk'];
            $nawnishan = $_POST['nawnishan'];
            $rwbar = $_POST['rwbar'];
            $zhwryxawtn = $_POST['zhwryxawtn'];
            $kalwpal = $_POST['kalwpal'];
            $nrx = $_POST['nrx'];
            $mobile = $_POST['mobile'];

            $sql="INSERT INTO mulkakan(xawanmulk,jorymulk,nawnishan,rwbar,zhwryxawtn,kalwpal,nrx,mobile) 
                VALUES ('$xawanmulk','$jorymulk','$nawnishan','$rwbar','$zhwryxawtn','$kalwpal','$nrx','$mobile')";                                    
            
            mysqli_query($conn,$sql) or die("<br><br>زیادکردن سەرکەوتوونەبوو.");

            echo "<br><br>بەسەرکەوتووی زیادکرا.";
        }

        if(isset($_POST['show']))
        {
            echo "<script>window.location.href='index.php';</script>";
        }
        ?>

    </form>

</body>
</html>