<?php
namespace App\Models;


class Resume {
public $data = [];
public function __construct($input = []){
$this->data = $this->sanitize($input);
}


private function sanitize($input){
$clean = [];
foreach($input as $k => $v){
if(is_array($v)){
$clean[$k] = array_map('htmlspecialchars', $v);
} else {
$clean[$k] = htmlspecialchars(trim($v));
}
}
return $clean;
}
}