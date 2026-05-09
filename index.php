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
            $book = "Hyperfocus";
            $hasRead = true;

            if($hasRead){
                $message = "You have read $book";
            }else{
                $message = "You did not read $book";
            }
        ?>

        <h1><?= $message ?></h1>
    </h1>
</body>
</html>