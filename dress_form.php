<?php require '../includes/config.php';need('admin');
$id=(int)($_GET['id']??0);$d=$id?row("SELECT * FROM dresses WHERE id=?",'i',$id):null;if($id&&!$d)go('dresses.php');
$e=[];$v=$d?:['name'=>'','type'=>'Dress','occasion'=>'Wedding','size'=>'M','color'=>'','price_per_day'=>'','deposit'=>'0','description'=>'','photo'=>'','worn_photo'=>'','status'=>'available'];
if($_SERVER['REQUEST_METHOD']==='POST'){chk();
 foreach(['name','type','occasion','size','color','price_per_day','deposit','description','status'] as $k)$v[$k]=trim($_POST[$k]??'');
 if($v['name']===''||$v['color']==='')$e[]='Name and color are required.';
 if(!in_array($v['type'],['Dress','Gown'])||!in_array($v['occasion'],OCCASIONS)||!in_array($v['size'],SIZES)||!in_array($v['status'],['available','hidden']))$e[]='Please choose valid options.';
 if(!is_numeric($v['price_per_day'])||$v['price_per_day']<=0||!is_numeric($v['deposit'])||$v['deposit']<0)$e[]='Price must be above 0 and deposit cannot be negative.';
 $er='';$p=upload('photo',$er);$w=upload('worn_photo',$er);if($p===false||$w===false)$e[]=$er;
 if(!$d&&!$p&&!$e)$e[]='Upload at least the main dress photo.';
 if(!$e){$ph=$p?:($d['photo']??'');$wp=$w?:($d['worn_photo']??null);
  if($d){q("UPDATE dresses SET name=?,type=?,occasion=?,size=?,color=?,price_per_day=?,deposit=?,description=?,photo=?,worn_photo=?,status=? WHERE id=?",'sssssddssssi',$v['name'],$v['type'],$v['occasion'],$v['size'],$v['color'],$v['price_per_day'],$v['deposit'],$v['description'],$ph,$wp,$v['status'],$id);
   if($p&&$d['photo'])@unlink(UPLOAD_DIR.$d['photo']);if($w&&$d['worn_photo'])@unlink(UPLOAD_DIR.$d['worn_photo']);flash('Dress updated.');}
  else{q("INSERT INTO dresses(name,type,occasion,size,color,price_per_day,deposit,description,photo,worn_photo,status) VALUES(?,?,?,?,?,?,?,?,?,?,?)",'sssssddssss',$v['name'],$v['type'],$v['occasion'],$v['size'],$v['color'],$v['price_per_day'],$v['deposit'],$v['description'],$ph,$wp,$v['status']);flash('Dress added.');}
  go('dresses.php');}}
head($d?'Edit dress':'Add dress',true);errs($e);?><h1><?=$d?'Edit dress':'Add dress'?></h1>
<form method="post" enctype="multipart/form-data" class="panel"><?=cf()?>
<label>Name<input name="name" value="<?=h($v['name'])?>" required></label>
<div class="two"><label>Type<select name="type"><?=opts(['Dress','Gown'],$v['type'])?></select></label><label>Style<select name="occasion"><?=opts(OCCASIONS,$v['occasion'])?></select></label>
<label>Size<select name="size"><?=opts(SIZES,$v['size'])?></select></label><label>Color<input name="color" value="<?=h($v['color'])?>" required></label>
<label>Price per day (₱)<input type="number" step="0.01" min="1" name="price_per_day" value="<?=h($v['price_per_day'])?>" required></label>
<label>Refundable deposit (₱)<input type="number" step="0.01" min="0" name="deposit" value="<?=h($v['deposit'])?>" required></label></div>
<label>Description (fabric, fit, length, care)<textarea name="description" rows="3"><?=h($v['description'])?></textarea></label>
<div class="two"><label>Dress photo (JPG, PNG, WEBP, max 2 MB)<input type="file" name="photo" accept="image/*" data-preview="p1"><img id="p1" class="prev" <?=$v['photo']?'src="'.img($v['photo']).'"':'hidden'?> alt=""></label>
<label>Worn sample photo (optional)<input type="file" name="worn_photo" accept="image/*" data-preview="p2"><img id="p2" class="prev" <?=$v['worn_photo']?'src="'.img($v['worn_photo']).'"':'hidden'?> alt=""></label></div>
<label>Visibility<select name="status"><option value="available" <?=$v['status']==='available'?'selected':''?>>Visible to customers</option><option value="hidden" <?=$v['status']==='hidden'?'selected':''?>>Hidden</option></select></label>
<button class="btn">Save dress</button> <a class="btn ghost" href="dresses.php">Cancel</a></form>
<?php foot();
