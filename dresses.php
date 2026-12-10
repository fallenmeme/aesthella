<?php require '../includes/config.php';need('admin');
if($_SERVER['REQUEST_METHOD']==='POST'){chk();$id=(int)$_POST['id'];$d=row("SELECT * FROM dresses WHERE id=?",'i',$id);$do=$_POST['do']??'';
 if($d&&$do==='toggle'){q("UPDATE dresses SET status=? WHERE id=?",'si',$d['status']==='available'?'hidden':'available',$id);flash('Visibility updated.');}
 elseif($d&&$do==='delete'){if(row("SELECT id FROM rentals WHERE dress_id=? LIMIT 1",'i',$id))flash('This dress has rental history, so it cannot be deleted. Hide it instead.','err');
  else{q("DELETE FROM dresses WHERE id=?",'i',$id);foreach([$d['photo'],$d['worn_photo']] as $f)if($f)@unlink(UPLOAD_DIR.$f);flash('Dress deleted.');}}
 go('dresses.php');}
$ds=rows("SELECT * FROM dresses ORDER BY id DESC");head('Dresses',true);?>
<h1>Dresses &amp; gowns <a class="btn" href="dress_form.php">Add dress</a></h1>
<?php if(!$ds):?><div class="empty">Nothing here yet. Add your first dress with its photos.</div><?php else:?>
<table><tr><th>Photos</th><th>Name</th><th>Type / occasion</th><th>Size</th><th>Price / day</th><th>Status</th><th></th></tr>
<?php foreach($ds as $d):?><tr><td><img class="thumb" src="<?=img($d['photo'])?>" alt=""><?php if($d['worn_photo']):?><img class="thumb" src="<?=img($d['worn_photo'])?>" alt=""><?php endif;?></td>
<td><?=h($d['name'])?></td><td><?=h($d['type'])?> · <?=h($d['occasion'])?></td><td><?=h($d['size'])?></td><td><?=money($d['price_per_day'])?></td><td><?=badge($d['status'])?></td>
<td class="acts"><a class="btn ghost" href="dress_form.php?id=<?=$d['id']?>">Edit</a>
<form method="post"><?=cf()?><input type="hidden" name="id" value="<?=$d['id']?>"><input type="hidden" name="do" value="toggle"><button class="btn ghost"><?=$d['status']==='available'?'Hide':'Show'?></button></form>
<form method="post" data-confirm="Delete this dress permanently?"><?=cf()?><input type="hidden" name="id" value="<?=$d['id']?>"><input type="hidden" name="do" value="delete"><button class="btn danger">Delete</button></form></td></tr><?php endforeach;?></table><?php endif;?>
<?php foot();
