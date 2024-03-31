<?php
require_once ('./my_scandir.php');
require_once ('./order.php');

function sort_opt($sort, $dir)
{
    $order = new Order(my_scandir($dir, 'r'));

    switch ($sort) {
        case 'alpha_asc':
            return $order->alpha_order(1);
        case 'alpha_desc':
            return $order->alpha_order(0);
        case 'size_asc':
            return $order->size_order(1);
        case 'size_desc':
            return $order->size_order(0);
    }
}

function displayDirectoryContents($contents)
{
    echo '<ul>';

    foreach ($contents as $key => $value) {
        echo '<li>';

        if ($key === 'files') {
            foreach ($value as $file) {
                echo '<li>';
                echo '<i class="far fa-file"></i>';
                echo '<a href="' . $_SERVER['REQUEST_URI'] . "/" . $file['info']['basename'] . '" target="_blank">' . $file['info']['basename'] . '</a>';
                echo ' - Taille: ' . $file['size'] . ' octets';
                echo ' - Dernière modification: ' . $file['modif'];
                echo '</li>';
            }
        } elseif (is_array($value) && array_key_exists('files', $value)) {
            echo '<i class="far fa-folder"></i>';
            echo '<a href="' . $_SERVER['REQUEST_URI'] . "/" . $key . '">' . $key . '</a>';
        } elseif ($key !== 'files') {
            echo '<i class="far fa-file"></i>';
            echo '<a href="' . $_SERVER['REQUEST_URI'] . "/" . $value['info']['basename'] . '" target="_blank">' . $value['info']['basename'] . '</a>';
        }

        echo '</li>';
    }

    echo '</ul>';
}


$request_uri = $_SERVER['REQUEST_URI'];
$dir = substr($request_uri, strpos($request_uri, '/h5ai') + strlen('/h5ai'));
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
    <?php
    if (isset($_GET['sort'])){
        $dir = strstr('.' . $dir, '?', true);
        $contents = my_scandir('.' . $dir, 'r');
        $dirs = sort_opt($_GET['sort'], $dir);
        displayDirectoryContents($dirs);
    }
    else{
        $contents = my_scandir('.' . $dir, 'r');
        displayDirectoryContents($contents);
    }
     ?>

    <form action="" method="GET">
        <label for="sort">Trier par:</label>
        <select name="sort" id="sort">
            <option value="alpha_asc">Nom (A-Z)</option>
            <option value="alpha_desc">Nom (Z-A)</option>
            <option value="size_asc">Taille croissante</option>
            <option value="size_desc">Taille décroissante</option>
        </select>
        <button type="submit">Trier</button>
    </form>
</body>

</html>
