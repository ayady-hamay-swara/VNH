<?php

namespace App;

class Controller
{
    protected function render($view, $data = [])
    {
        extract($data);

        include BASE_PATH . '/app/Views/' . $view . '.php';
    }
}