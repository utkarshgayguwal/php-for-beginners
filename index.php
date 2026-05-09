<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo</title>
</head>
<body>
    <h1>
        <?php
            $books = [
                [
                    'name' => "HyperFocus",
                    'author' => "Himanshu Gayguwal",
                    'purchaseUrl' => "www.example1.com"
                ],
                [
                    'name' => "You Can't Hurt Me",
                    'author' => "David Goggins",
                    'purchaseUrl' => "www.example2.com"
                ]
            ];
        ?>

        <h2>Recommended Books:</h2>
        <ul>
            <?php foreach ($books as $book): ?>
                <li><a href="<?= $book['purchaseUrl'] ?>"><?= $book['name'] ?></a></li>
            <?php endforeach ?>
        </ul>
    </h1>
</body>
</html>