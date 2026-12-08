<?php
require 'config.php';
try{
 $p=new PDO('mysql:host='.DB_HOST.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
 $p->exec('CREATE DATABASE IF NOT EXISTS `'.DB_NAME.'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');$p->exec('USE `'.DB_NAME.'`');
 $sql=file_get_contents(__DIR__.'/database/schema.sql');foreach(array_filter(array_map('trim',explode(';',$sql))) as $q)$p->exec($q);
 if(!(int)$p->query('SELECT COUNT(*) FROM services')->fetchColumn()){
  $s=$p->prepare('INSERT INTO services(title,description,base_price) VALUES(?,?,?)');
  foreach([['Визитки','Печать визиток',650],['Листовки A5','Печать листовок',900],['Буклеты','Буклеты с фальцовкой',1800],['Плакаты A3','Полноцветная печать',1200],['Бланки','Фирменные бланки',750],['Каталоги','Многостраничная печать',4200]] as $r)$s->execute($r);
 }
 $s=$p->prepare('INSERT IGNORE INTO users(name,email,password_hash,role) VALUES(?,?,?,?)');
 foreach([['Менеджер Типографии','manager@print.local','manager123','manager'],['Анна Заказчик','client@print.local','client123','customer'],['Иван Клиент','ivan@print.local','client123','customer'],['Мария Клиент','maria@print.local','client123','customer']] as $u)$s->execute([$u[0],$u[1],password_hash($u[2],PASSWORD_DEFAULT),$u[3]]);
 $p->exec("INSERT IGNORE INTO customers(user_id) SELECT id FROM users WHERE role='customer'");$ids=$p->query("SELECT c.id FROM customers c JOIN users u ON u.id=c.user_id WHERE u.role='customer' ORDER BY c.id")->fetchAll(PDO::FETCH_COLUMN);$sv=$p->query('SELECT id,base_price FROM services ORDER BY id')->fetchAll();
 if(!(int)$p->query('SELECT COUNT(*) FROM orders')->fetchColumn()){
  $q=$p->prepare('INSERT INTO orders(customer_id,service_id,quantity,paper,deadline,status,total_price,comment) VALUES(?,?,?,?,?,?,?,?)');
  for($i=0;$i<11;$i++){ $u=$ids[$i%count($ids)];$service=$sv[$i%count($sv)];$qty=[200,500,100,50,1000,30,250,750,120,400,60][$i];$q->execute([$u,$service['id'],$qty,'Мелованная бумага 150 г/м²',date('Y-m-d',strtotime('+'.(10+$i).' days')),['new','approved','in_progress','ready','completed','new','approved','in_progress','ready','new','completed'][$i],$service['base_price']*$qty/100,'Учебный пример №'.($i+1)]); }
 }
 echo '<h1>Установка завершена</h1><p>База и учебные данные созданы.</p><p><a href="index.php">Открыть сайт</a></p><p>Менеджер: manager@print.local / manager123</p><p>Клиент: client@print.local / client123</p><b>После установки удалите install.php.</b>';
}catch(Throwable $e){http_response_code(500);echo 'Ошибка установки: '.e($e->getMessage());}
