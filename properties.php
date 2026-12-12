<?php require 'inc.php';need();$m=mgr();
if(post()&&$m){$id=(int)$_POST['id'];
if($_POST['a']=='save'){$f=[trim($_POST['title']),trim($_POST['location']),(int)$_POST['price'],(int)$_POST['beds'],(int)$_POST['baths'],(int)$_POST['sqft'],$_POST['status']];
if($id)q("UPDATE properties SET title=?,location=?,price=?,beds=?,baths=?,sqft=?,status=? WHERE id=?",array_merge($f,[$id]));
else q("INSERT INTO properties(title,location,price,beds,baths,sqft,status) VALUES(?,?,?,?,?,?,?)",$f);}
if($_POST['a']=='del')q("DELETE FROM properties WHERE id=?",[$id]);
header('Location: properties.php');exit;}
$s=trim($_GET['s']??'');$rows=q("SELECT * FROM properties WHERE title LIKE ? OR location LIKE ? ORDER BY id DESC",["%$s%","%$s%"])->fetchAll();
top('Properties','properties');?>
<form class="bar" method="get"><input name="s" placeholder="Search title or location" value="<?=h($s)?>"><button class="btn ghost">Search</button><?php if($m)echo '<button type="button" class="btn" data-open="pf">Add property</button>';?></form>
<?php if(!$rows)echo '<p class="mut">No properties yet.</p>';?>
<div class="grid"><?php foreach($rows as $p){echo '<div class="card prop"><h3>'.h($p['title']).'</h3><p class="mut">'.h($p['location']).'</p><div class="price">'.inr($p['price']).'</div><p class="mut">'.(int)$p['beds'].' beds · '.(int)$p['baths'].' baths · '.(int)$p['sqft'].' sq ft</p><span class="pill '.h($p['status']).'">'.h($p['status']).'</span>';
if($m)echo ' <button class="btn ghost" data-open="pf" data-j=\''.h(json_encode($p)).'\'>Edit</button><form method="post" onsubmit="return confirm(\'Delete?\')">'.tk().'<input type="hidden" name="a" value="del"><input type="hidden" name="id" value="'.$p['id'].'"><button class="btn del">Delete</button></form>';echo '</div>';}?></div>
<dialog id="pf"><form method="post"><?=tk()?><input type="hidden" name="a" value="save"><input type="hidden" name="id"><h2>Property</h2>
<label>Title<input name="title" required></label><label>Location<input name="location"></label><label>Price (₹)<input name="price" type="number"></label><label>Beds<input name="beds" type="number"></label><label>Baths<input name="baths" type="number"></label><label>Area (sq ft)<input name="sqft" type="number"></label>
<label>Status<select name="status"><option>Available</option><option>Hold</option><option>Sold</option></select></label><div class="end"><button type="button" class="btn ghost" data-close>Cancel</button><button class="btn">Save property</button></div></form></dialog>
<?php bottom();?>
