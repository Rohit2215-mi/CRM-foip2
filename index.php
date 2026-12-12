<?php require 'inc.php';$err='';
if(me()){header('Location: dashboard.php');exit;}
if(post()){$u=q("SELECT * FROM users WHERE email=?",[strtolower(trim($_POST['email']))])->fetch();
if(!$u||!password_verify($_POST['password'],$u['password']))$err='Wrong email or password.';
elseif($u['status']!=='active')$err=$u['status']==='pending'?'Your access request is waiting for approval.':'Your access request was declined.';
else{session_regenerate_id(true);$_SESSION['u']=['id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];header('Location: dashboard.php');exit;}}
head('Sign in','auth');?>
<form method="post" class="card"><b class="logo">foip2.0</b><h1>Sign in</h1><?php if($err)echo '<p class="err">'.h($err).'</p>';?><?=tk()?>
<label>Work email<input name="email" type="email" required></label><label>Password<input name="password" type="password" required></label>
<button class="btn">Sign in</button><p>New here? <a href="register.php">Request employee access</a></p></form></body></html>
