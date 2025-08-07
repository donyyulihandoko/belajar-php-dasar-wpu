<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .warna {
            background-color : red;
        }
    </style>
</head>
<body>
    <!-- <table border="1" cellpadding = "10" cellspacing="0">
    <?php 
    for ($i=1; $i <= 3 ; $i++) {
        echo "<tr>";
        for ($j =1; $j <= 5 ; $j++) { 
            echo "<td>$i,$j</td>";
        }
        echo "</tr>";
    }
    
    ?>
    
   </table> -->

   <table border="1" cellpadding="10" cellspacing="1">

        <?php for($a=1; $a<=5; $a++):?>
            <?php if($a % 2 == 1) : ?>
                <tr class = "warna" >
            <?php else : ?>
                <tr>
            <?php endif; ?>
            <?php if ($a %2 == 0) :?>
			<tr class="warna">
			<?php else : ?>
			<tr>
			<?php endif; ?>	
            <tr>
                <?php for($b=1; $b<=5; $b++): ?>
                    <td><?= $a,$b;?></td>
                <?php endfor ?>
            </tr>
        <?php endfor ?>

    

   </table>

 


</body>
</html>