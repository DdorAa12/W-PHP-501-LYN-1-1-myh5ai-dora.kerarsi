<?php
// include 'my_scandir.php';

class Order
{
    public $dir;

    public function __construct($dir)
    {
        $this->dir = $dir;
    }

    public function print_dir_icon()
    {
        

    }
    public function alpha_order($order)
    {
        foreach ($this->dir as $key => $value) {
            if ($key == 'files') {
                usort($this->dir['files'], function ($a, $b) use ($order) {
                    if ($order) {
                        return strcmp($a['info']['basename'], $b['info']['basename']);
                    } else {
                        return strcmp($b['info']['basename'], $a['info']['basename']);

                    }
                });
            } else if (is_array($this->dir[$key])) {
                $subArrayObject = new self($this->dir[$key]);
                $this->dir[$key] = $subArrayObject->size_order($order);
            }
        }
        return $this->dir;

    }
    public function size_order($order)
    {
        foreach ($this->dir as $key => $value) {
            if ($key == 'files') {
                usort($this->dir['files'], function ($a, $b) use ($order) {
                    if ($order) {
                        return strcmp($a['size'], $b['size']);
                    } else {
                        return strcmp($b['size'], $a['size']);

                    }
                });
            } else if (is_array($this->dir[$key])) {
                $subArrayObject = new self($this->dir[$key]);
                $this->dir[$key] = $subArrayObject->size_order($order);
            }
        }
        return $this->dir;

    }


}