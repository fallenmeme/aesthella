<?php require '../includes/config.php';need('admin');
$s=row("SELECT (SELECT COUNT(*) FROM dresses) d,(SELECT COUNT(*) FROM rentals WHERE status='pending') p,(SELECT COUNT(*) FROM rentals WHERE status='picked_up') a,(SELECT COUNT(*) FROM users WHERE role='user') u,(SELECT COALESCE(SUM(total),0) FROM rentals WHERE payment_status='paid') r");
$pend=rows("SELECT r.*,d.name,u.fullname FROM rentals r JOIN dresses d ON d.id=r.dress_id JOIN users u ON u.id=r.user_id WHERE r.status='pending' ORDER BY r.id LIMIT 10");
head('Dashboard',true);?><h1>Dashboard</h1>
<div class="stats"><div><b><?=$s['d']?></b>Dresses &amp; gowns</div><div><b><?=$s['p']?></b>Pending requests</div><div><b><?=$s['a']?></b>Currently rented out</div><div><b><?=$s['u']?></b>Customers</div><div><b><?=money($s['r'])?></b>Paid revenue</div></div>
<h2>Requests waiting for you</h2><?php if(!$pend):?><div class="empty">No pending requests.</div><?php else:?>
<table><tr><th>#</th><th>Customer</th><th>Dress</th><th>Dates</th><th>Total</th></tr><?php foreach($pend as $r):?>
<tr><td><?=$r['id']?></td><td><?=h($r['fullname'])?></td><td><?=h($r['name'])?></td><td><?=h($r['start_date'])?> to <?=h($r['end_date'])?></td><td><?=money($r['total'])?></td></tr><?php endforeach;?></table>
<p><a class="btn" href="rentals.php?s=pending">Review requests</a></p><?php endif;?>
<?php foot();
