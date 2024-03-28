<?php
require_once ('./my_scandir.php');
require_once ('./order.php');
$request_uri = $_SERVER['REQUEST_URI'];
$dir = substr($request_uri, strpos($request_uri, '/h5ai') + strlen('/h5ai'));
$dir = my_scandir('.' . $dir, 'r');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>Document</title>
</head>

<body>
    <h1>
        <?php echo $request_uri; ?>
    </h1>
    <ul>
        <?php foreach ($dir as $key => $value): ?>
            <?php if (is_array($value) && array_key_exists('files', $value)): ?>

                <li>
                    <i class="far fa-folder"></i>
                    <a href="<?php echo $request_uri . "/" . $key; ?>">
                        <?php echo $key; ?>
                    </a>
                </li>
            <?php else: ?>
                <li>
                    <i class="far fa-file"></i>
                    <a href="<?php file_get_contents($value['info']['basename']); ?>" target="_blank">
                        <?php echo $value[0]['info']['basename']; ?>
                    </a>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>
</body>

</html>