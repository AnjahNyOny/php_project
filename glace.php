<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php
        $parfums = [
            'fraise' => 4,
            'vanille' => 5,
            'chocolat' => 3
        ];
        $cornets = [
            'cornet' => 2,
            'pot' => 3
        ];
        $supplements = [
            'pepites' => 1,
            'chantilli' => 0.5
        ];
    ?>

    <form action="/glace.php" method="GET">

       <h1>PARFUMS</h1>
        <?php foreach($parfums as $parfum => $prix): ?>
            <div class="checbox">
                <label>
                    <input type="checkbox" name="parfums[]" value="<?= $parfum ?>">
                    <?= $parfum ?> : <?= $prix ?>$
                </label>
            </div>
        <?php endforeach ?>    

        <h1>CORNETS</h1>
        <?php foreach($cornets as $cornet => $prix): ?>
            <div class="radio">
                <input type="radio" name="$cornets[]" value="<?= $cornet ?>">
                <?= $cornet ?> : <?= $prix ?>$
            </div>
        <?php endforeach ?>

        <h1>SUPPLEMENTS</h1>
        <?php foreach($supplements as $supplement => $prix): ?>
            <div class="checkbox">
                <input type="checkbox" name="$supplements[]" value="<?= $supplement ?>">
                <?= $supplement ?> : <?= $prix ?>$
            </div>
        <?php endforeach ?>

            <button type="submit">Composer</button>

    </form>
</body>
</html>