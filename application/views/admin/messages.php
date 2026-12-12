<?php foreach ($rows as $m): ?>
<div class="card mb-2 <?= $m->is_read ? '' : 'border-warning' ?>"><div class="card-body">
  <div class="d-flex justify-content-between flex-wrap gap-1"><b><?= e($m->name) ?></b><small class="text-muted"><?= e($m->created_at) ?></small></div>
  <div class="small mb-2"><?= e($m->phone) ?><?= $m->email ? ' &middot; '.e($m->email) : '' ?></div>
  <p class="mb-3"><?= nl2br(e($m->message)) ?></p>
  <div class="d-flex flex-wrap gap-2">
    <a class="btn btn-sm btn-wa" href="<?= e(wa_link($m->phone)) ?>" target="_blank" rel="noopener">Balas WhatsApp</a>
    <?php if (!$m->is_read): ?><?= form_open('admin/messages/read/'.$m->id) ?><button class="btn btn-sm btn-navy" type="submit">Tandai dibaca</button><?= form_close() ?><?php endif; ?>
    <?= form_open('admin/messages/delete/'.$m->id, array('data-confirm' => 'Hapus pesan ini?')) ?><button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button><?= form_close() ?>
  </div>
</div></div>
<?php endforeach; if (!$rows): ?><p class="text-muted">Belum ada pesan.</p><?php endif; ?>
