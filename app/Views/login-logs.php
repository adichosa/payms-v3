<?= $this->extend('main') ?>
<?= $this->section('styles') ?>
<style></style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>


<div class="content-wrapper">
<div class="container-fluid">


<div class="card">
<div class="card-header">
<h3 class="card-title">User Login History</h3>
</div>


<div class="card-body table-responsive p-0">
<table class="table table-hover text-nowrap">
<thead>
<tr>
<th>#</th>
<th>User</th>
<th>IP Address</th>
<th>Browser</th>
<th>Date & Time</th>
</tr>
</thead>
<tbody>
<?php if ($logs): ?>
<?php foreach ($logs as $log): ?>
<tr>
<td><?= esc($log['id']) ?></td>
<td>
<span class="badge badge-info">
<?= esc(@$log['user']['fullname']) ?>
</span>
</td>
<td><?= esc($log['ip_address']) ?></td>
<td>
<i class="fas fa-desktop"></i>
<?= esc(substr($log['user_agent'], 0, 50)) ?>
</td>
<td>
<span class="text-muted">
<?= date('Y-m-d H:i', strtotime($log['logged_at'])) ?>
</span>
</td>
</tr>
<?php endforeach ?>
<?php else: ?>
<tr>
<td colspan="5" class="text-center text-muted">No logs found</td>
</tr>
<?php endif ?>
</tbody>
</table>
</div>


<div class="card-footer clearfix">
<?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>
</div>
</div>


</div>
<?= $this->endSection() ?>