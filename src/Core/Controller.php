<?php

class Controller{

    public static function renderView(string $file,array $data = []){
        extract($data,EXTR_SKIP);
        require_once(dirname(__DIR__)."/View/$file.html.php");
    }
}