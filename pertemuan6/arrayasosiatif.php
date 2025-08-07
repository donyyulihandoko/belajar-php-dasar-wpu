<?php 
// array asosiatif (array didalam array)
$angka = [[1,2,3],[4,5,6],[7,8,9]];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penerapan Array Asosiatif</title>
    <style>
        .kotak {
            width : 50px;
            height: 50px;
            text-align : center;
            background-color : salmon;
            line-height : 50px;
            margin : 3px;
            float : left;
            transition :1s;
        
        }
        .clear {
            clear: both;
        }
        .kotak:hover{
            transform : rotate(180deg);
            border-radius: 50%;
        }
    </style>
</head>
<body>
    <h1>Penerapan Array Multidimensi</h1>
<?php foreach($angka as $a) : ?>
    <?php foreach($a as $b): ?>
         <div class="kotak"><?= $b;?></div>
    <?php endforeach; ?>
    <div class="clear"></div>
<?php endforeach; ?>
</body>
</html>