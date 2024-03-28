<?php

function my_scandir($dpath, $opt)
{
    $files = array();
    $elem = glob($dpath . "/*");

    foreach ($elem as $value) {
        if (is_dir($value)) {

            $subdir = my_scandir($value, $opt);
            $files[basename($value)] = $subdir;
        } else {

            $date_modif = date("Y-m-d H:i:s", filemtime($value));

            $files['files'][] = array(
                'info' => pathinfo($value),
                'modif' => $date_modif,
                'size' => filesize($value)
            );
        }
    }
    return $files;
}

// print_r(my_scandir('.' , 'r'));