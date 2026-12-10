<?php require '../includes/config.php';$u=need('user');nt_table();
$ns=rows("SELECT * FROM notifications WHERE user_id=? ORDER BY id DESC LIMIT 50",'i',$u['id']);
q("UPDATE notifications SET is_read=1 WHERE user_id=? AND is_read=0",'i',$u['id']);
head('Notifications');?><h1>Notifications</h1>
<?php if(!$ns):?><div class="empty">No notifications yet.</div><?php endif;?>
<?php foreach($ns as $n):?><div class="row note<?=$n['is_read']?'':' new'?>"><div><p><?=h($n['message'])?></p><p class="muted"><?=h($n['created_at'])?></p></div></div><?php endforeach;?>
<p><a class="btn ghost" href="my_rentals.php">View my rentals</a></p>
<?php foot();