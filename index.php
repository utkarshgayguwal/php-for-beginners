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
                "HyperFocus", "Make Time", "Ikigai",
            ];
        ?>

        <h2>Recommended Books:</h2>
        <ul>
            <?php foreach ($books as $book): ?>
                <li><?= $book ?></li>
            <?php endforeach ?>
        </ul>
    </h1>
</body>
</html>