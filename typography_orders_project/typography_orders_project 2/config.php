<?php
declare(strict_types=1);
session_start();
const DB_HOST='127.0.0.1'; const DB_NAME='typography_orders'; const DB_USER='root'; const DB_PASS='';
function db(): PDO {
 static $pdo=null; if($pdo) return $pdo;
 $pdo=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[
 PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
 return $pdo;
}
function e($v): string { return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function csrf(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function check_csrf(): void { if(!hash_equals(csrf(),(string)($_POST['csrf']??''))){http_response_code(400);exit('Некорректный запрос.');} }
function me(): ?array { return $_SESSION['user']??null; }
function login_required(): void { if(!me()){header('Location: login.php');exit;} }
function manager_required(): void { login_required(); if(me()['role']!=='manager'){http_response_code(403);exit('Недостаточно прав');} }
function notice($s): void { $_SESSION['notice']=$s; }
function money($v): string { return number_format((float)$v,2,',',' ').' ₽'; }
