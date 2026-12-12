<?php require 'inc.php';$err='';$ok='';
if(post()){$n=trim($_POST['name']);$e=strtolower(trim($_POST['email']));$p=$_POST['password'];
if(!$n||!filter_var($e,FILTER_VALIDATE_EMAIL)||strlen($p)<8)$err='Enter your name, a valid email and a password of 8+ characters.';
elseif(q("SELECT 1 FROM users WHERE email=?",[$e])->fetch())$err='This email is already registered.';
else{$first=!q("SELECT 1 FROM users")->fetch();
q("INSERT INTO users(name,email,password,role,status) VALUES(?,?,?,?,?)",[$n,$e,password_hash($p,PASSWORD_DEFAULT),$first?'admin':'employee',$first?'active':'pending']);
$ok=$first?'Admin account created. You can sign in now.':'Request sent. An admin will approve your access.';}}
head('Request access','auth');?>
<form method="post" class="card"><b class="logo">foip2.0</b><h1>Request access</h1><?php if($err)echo '<p class="err">'.h($err).'</p>';if($ok)echo '<p class="ok">'.h($ok).'</p>';?><?=tk()?>
<label>Full name<input name="name" required></label><label>Work email<input name="email" type="email" required></label><label>Password<input name="password" type="password" minlength="8" required></label>
<button class="btn">Send request</button><p><a href="index.php">Back to sign in</a></p></form></body></html>
