<?php
//http://api.blog.ru/posts/2
require 'connectBD.php';
require 'functions.php';
//die(print_r($_POST));
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$params = explode('/',$_GET['q']);
$type = $params[0];
if (isset($params[1])){
    $id = $params[1];
}

switch($method) {
    case 'GET':
        if ($type === 'posts'){
            if (isset($id)){
                getPost($pdo,$id);
            } else {
                getPosts($pdo);
            } 
        }
        break;
    case 'POST':
        if ($type === 'posts'){
            addPost($pdo,$_POST);
        }
        break;
    case 'PATCH':
        if ($type === 'posts'){
            if(isset($id)){                
                $date = file_get_contents('php://input');
                $date = json_decode($date, true);                               
                updatePost($pdo,$id,$date);
            }
        } 
        break;
    case 'DELETE':
        if ($type === 'posts'){
            if(isset($id)){
                deletePosts($pdo, $id);
            }
        }
        break;
}