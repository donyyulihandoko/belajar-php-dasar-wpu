<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penerapan Pengkondisian</title>
    <style>
        .warna-baris{
            background-color:red;

        }
    </style>
</head>
<body>
    <table border="1" cellpadding="10" cellspacing="0">
        <?php for($x=1; $x<=10; $x++) : ?> 
            <?php if($x % 2 == 1) : ?>
                <tr class="warna-baris">
            <?php else : ?>
                <tr>
            <?php endif;?>
            <tr>
                <?php for ($y=1; $y<=10; $y++):?>
                    <td><?= "$x,$y" ?></td>
                <?php endfor ?>
            </tr>
        <?php endfor ?>
    </table>
</body>
</html>