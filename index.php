<?php require 'includes/config.php';
$q=trim($_GET['q']??'');$ty=$_GET['type']??'';$oc=$_GET['occasion']??'';$sz=$_GET['size']??'';
$sql="SELECT * FROM dresses WHERE status='available'";$t='';$p=[];
if($q!==''){$sql.=" AND (name LIKE ? OR color LIKE ? OR description LIKE ?)";$t.='sss';$l="%$q%";array_push($p,$l,$l,$l);}
if($ty!==''){$sql.=" AND type=?";$t.='s';$p[]=$ty;}
if($oc!==''){$sql.=" AND occasion=?";$t.='s';$p[]=$oc;}
if($sz!==''){$sql.=" AND size=?";$t.='s';$p[]=$sz;}
$items=rows($sql." ORDER BY id DESC",$t,...$p);
head('Browse');?>
<section class="hero"><h1>Wear the moment.</h1><p>Gowns and dresses from my own closet, shared so you can feel as radiant as I did, at a rate that is kind to your pocket.</p></section>
<form class="filters" method="get"><input name="q" placeholder="Search name, color, details" value="<?=h($q)?>">
<select name="type"><option value="">Dress or gown</option><?=opts(['Dress','Gown'],$ty)?></select>
<select name="occasion"><option value="">Any style</option><?=opts(OCCASIONS,$oc)?></select>
<select name="size"><option value="">Any size</option><?=opts(SIZES,$sz)?></select><button class="btn">Search</button></form>
<?php if(!$items):?><div class="empty">No dresses match your search. Try clearing a filter.</div><?php endif;?>
<div class="grid"><?php foreach($items as $d):?>
<a class="card" href="dress.php?id=<?=$d['id']?>"><div class="ph"><img src="<?=img($d['photo'])?>" alt="<?=h($d['name'])?>"><?php if($d['worn_photo']):?><img class="alt" src="<?=img($d['worn_photo'])?>" alt="<?=h($d['name'])?> worn"><span class="tag">Worn sample</span><?php endif;?></div>
<div class="ci"><h3><?=h($d['name'])?></h3><p class="muted"><?=h($d['type'])?> · <?=h($d['occasion'])?> · Size <?=h($d['size'])?></p><b><?=money($d['price_per_day'])?> / day</b></div></a>
<?php endforeach;?></div>
<?php foot();
