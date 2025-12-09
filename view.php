<?php
require_once("db.php");

$id = $_REQUEST['sendid']; 
$result = mysqli_query($conn,"SELECT * FROM mulkakan WHERE ID  = '$id'");

if (!$result) {
    die("هەڵەیەک ڕوویدا.");
}

$test = mysqli_fetch_array($result);

$xawanmulk = $test['xawanmulk'];
$jorymulk  = $test['jorymulk'];                  
$nawnishan = $test['nawnishan'];
$rwbar     = $test['rwbar'];
$zhwryxawtn= $test['zhwryxawtn'];
$kalwpal   = $test['kalwpal'];
$nrx       = $test['nrx'];
$mobile    = $test['mobile'];

if(isset($_POST['save']))
{   
    $xawanmulk_save = $_POST['xawanmulk'];
    $jorymulk_save  = $_POST['jorymulk'];
    $nawnishan_save = $_POST['nawnishan'];
    $rwbar_save     = $_POST['rwbar'];
    $zhwryxawtn_save= $_POST['zhwryxawtn'];
    $kalwpal_save   = $_POST['kalwpal'];
    $nrx_save       = $_POST['nrx'];
    $mobile_save    = $_POST['mobile'];

    $sql="UPDATE mulkakan SET 
          xawanmulk ='$xawanmulk_save', 
          jorymulk ='$jorymulk_save',
          nawnishan ='$nawnishan_save',
          rwbar ='$rwbar_save', 
          zhwryxawtn='$zhwryxawtn_save', 
          kalwpal='$kalwpal_save', 
          nrx='$nrx_save', 
          mobile='$mobile_save' 
          WHERE ID = '$id'";
    
    $run=mysqli_query($conn,$sql);
    if(!$run) {
        die("هەڵەیەک ڕوویدا.");
    } else {
        header("Location: index.php"); 
        exit();
    }   
}
?>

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
                background-color: #fff;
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
                font-family: 'Rabar21';
            }
            
            input[type="submit"] {
                padding: 10px 20px;
                cursor: pointer;
                background-color: #007bff;
                color: white;
                border: none;
                border-radius: 4px;
                width: 100%;
            }
            
            input[type="submit"]:hover {
                background-color: #0056b3;
            }

            a.cancel-btn {
                display: block;
                margin-top: 10px;
                color: #666;
                text-decoration: none;
                font-size: 14px;
            }
        </style>
    </head>
    <body>

        <form method="post" action="">

            <h3>دەستکاری کردنی زانیارییەکان</h3>

            <label>ناوی خاوەن موڵک:</label><br>
            <input type="text" name="xawanmulk" value="<?php echo $xawanmulk; ?>" /> 

            <label>جۆری موڵک:</label><br>
            <select name="jorymulk">
                <option value="زەوی" <?php if($jorymulk=="زەوی") echo 'selected'; ?>>زەوی</option>
                <option value="خانوو" <?php if($jorymulk=="خانوو") echo 'selected'; ?>>خانوو</option>
                <option value="دوکان" <?php if($jorymulk=="دوکان") echo 'selected'; ?>>دوکان</option>
                <option value="شوقە" <?php if($jorymulk=="شوقە") echo 'selected'; ?>>شوقە</option>
            </select>

            <label>ناونیشان:</label><br>
            <input type="text" name="nawnishan" value="<?php echo $nawnishan; ?>" /> 

            <label>ڕووبەر (مەتر دووجا):</label><br>
            <input type="number" name="rwbar" value="<?php echo $rwbar; ?>" /> 

            <label>ژووری خەوتن:</label><br>
            <select name="zhwryxawtn">
                <option value="نییە" <?php if($zhwryxawtn=="نییە") echo 'selected'; ?>>نییە</option>
                <option value="1" <?php if($zhwryxawtn=="1") echo 'selected'; ?>>1</option>
                <option value="2" <?php if($zhwryxawtn=="2") echo 'selected'; ?>>2</option>
                <option value="3" <?php if($zhwryxawtn=="3") echo 'selected'; ?>>3</option>
            </select> 

            <br>
            <label>کەلوپەل:</label><br>
            بەڵێ <input type="radio" name="kalwpal" value="بەڵێ" <?php if($kalwpal=="بەڵێ") echo 'checked'; ?> />
            نەخێر <input type="radio" name="kalwpal" value="نەخێر" <?php if($kalwpal=="نەخێر") echo 'checked'; ?> /> 
            <br><br>

            <label>نرخ:</label><br>
            <input type="number" name="nrx" value="<?php echo $nrx; ?>" /> 

            <label>مۆبایل:</label><br>
            <input type="tel" name="mobile" value="<?php echo $mobile; ?>" /> 

            <br>
            <input type="submit" name="save" value="نوێکردنەوە" />
            
            <a href="index.php" class="cancel-btn">گەڕانەوە</a>

        </form>

    </body>
</html>