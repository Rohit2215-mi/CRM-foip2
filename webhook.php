<?php
// Meta Lead Ads webhook. Callback URL: https://YOURDOMAIN/webhook.php  Verify token: META_VERIFY_TOKEN in config.php
require __DIR__.'/config.php';
$db=new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
if($_SERVER['REQUEST_METHOD']==='GET'){
 if(($_GET['hub_mode']??'')==='subscribe'&&hash_equals(META_VERIFY_TOKEN,$_GET['hub_verify_token']??'')){echo $_GET['hub_challenge'];}else{http_response_code(403);}
 exit;}
$raw=file_get_contents('php://input');
if(META_APP_SECRET&&!hash_equals('sha256='.hash_hmac('sha256',$raw,META_APP_SECRET),$_SERVER['HTTP_X_HUB_SIGNATURE_256']??'')){http_response_code(403);exit;}
$d=json_decode($raw,true);
foreach(($d['entry']??[]) as $e)foreach(($e['changes']??[]) as $c){
 $id=$c['value']['leadgen_id']??null;if(!$id)continue;
 $ch=curl_init("https://graph.facebook.com/v19.0/$id?access_token=".urlencode(META_PAGE_TOKEN));curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>1,CURLOPT_TIMEOUT=>15]);
 $r=json_decode(curl_exec($ch),true);curl_close($ch);if(empty($r['field_data']))continue;
 $f=[];foreach($r['field_data'] as $x)$f[$x['name']]=$x['values'][0]??'';
 $name=$f['full_name']??trim(($f['first_name']??'').' '.($f['last_name']??''));
 $extra=array_diff_key($f,array_flip(['full_name','first_name','last_name','phone_number','email']));
 $note=implode("\n",array_map(fn($k,$v)=>"$k: $v",array_keys($extra),$extra));
 // auto-assign to the active employee with the fewest leads
 $as=$db->query("SELECT u.id FROM users u LEFT JOIN leads l ON l.assigned_to=u.id WHERE u.status='active' AND u.role='employee' GROUP BY u.id ORDER BY COUNT(l.id) LIMIT 1")->fetchColumn()?:null;
 $db->prepare("INSERT IGNORE INTO leads(name,phone,email,interest,source,status,notes,assigned_to,meta_lead_id) VALUES(?,?,?,?,?,?,?,?,?)")
    ->execute([$name,$f['phone_number']??'',$f['email']??'','Meta Lead Ad','Meta','New',$note,$as,$id]);
}
echo 'OK';
