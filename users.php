<?php require '../includes/config.php';need('admin');
$us=rows("SELECT u.*,(SELECT COUNT(*) FROM rentals r WHERE r.user_id=u.id) n FROM users u WHERE u.role='user' ORDER BY u.id DESC");head('Customers',true);?><h1>Customers</h1>
<?php if(!$us):?><div class="empty">No customers have registered yet.</div><?php else:?><table><tr><th>Name</th><th>Email</th><th>Phone</th><th>Rentals</th><th>Joined</th></tr>
<?php foreach($us as $x):?><tr><td><?=h($x['fullname'])?></td><td><?=h($x['email'])?></td><td><?=h($x['phone'])?></td><td><?=$x['n']?></td><td><?=h(substr($x['created_at'],0,10))?></td></tr><?php endforeach;?></table><?php endif;?>
<?php foot();
