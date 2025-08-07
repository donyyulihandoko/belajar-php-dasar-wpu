<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1" cellpadding="10" cellspacing="0">
   <?php $a=1;  $b=1;?>
   <?php while($a <=3 ) {?>
    <tr>
        <?php while($b <= 5){ ?>
            <td> <?php echo "$a,$b" ;?> </td>
        <?php  $b++;} ?>
    </tr>

    <?php $a++;} ?>
    </table>
</body>
</html>