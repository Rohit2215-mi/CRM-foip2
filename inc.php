<?php
require __DIR__.'/config.php';
session_start();
$db=new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES);}
function q($sql,$p=[]){global $db;$s=$db->prepare($sql);$s->execute($p);return $s;}
function me(){return $_SESSION['u']??null;}
function mgr(){return in_array(me()['role']??'',['admin','hr']);}
function need($roles=null){$u=me();if(!$u){header('Location: index.php');exit;}if($roles&&!in_array($u['role'],$roles))die('Not allowed');}
function csrf(){return $_SESSION['t']??($_SESSION['t']=bin2hex(random_bytes(16)));}
function post(){if($_SERVER['REQUEST_METHOD']!=='POST')return false;if(!hash_equals(csrf(),$_POST['t']??''))die('Session expired, reload the page');return true;}
function tk(){return '<input type="hidden" name="t" value="'.csrf().'">';}
function inr($n){$s=(string)(int)$n;if(strlen($s)>3)$s=preg_replace('/\B(?=(\d{2})+(?!\d))/',',',substr($s,0,-3)).','.substr($s,-3);return '₹'.$s;}
function head($t,$c=''){echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($t).' · foip2.0</title><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/style.css"></head><body class="'.$c.'">';}
function top($t,$a){$u=me();head($t);
$nav=['dashboard'=>'Dashboard','leads'=>'Leads','properties'=>'Properties','feedback'=>'Call activity'];if(mgr())$nav['team']='Team';
$ini=strtoupper(implode('',array_map(fn($w)=>$w[0],array_slice(explode(' ',$u['name']),0,2))));
echo '<aside><b class="logo">foip2.0</b>';foreach($nav as $k=>$v)echo '<a href="'.$k.'.php" class="'.($a==$k?'on':'').'">'.$v.'</a>';
echo '</aside><main><header><button id="burger" aria-label="Menu">☰</button><span class="sp"></span><a class="btn ghost" href="logout.php">Sign out</a><span class="av" title="'.h($u['role']).'">'.h($ini).'</span></header><section><h1>'.h($t).'</h1>';}
function bottom(){echo '</section></main><script src="assets/app.js"></script></body></html>';}
