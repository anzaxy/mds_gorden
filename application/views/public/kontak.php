<section class="page-head">
  <div class="container">
    <nav class="crumb" aria-label="Breadcrumb">
      <a href="<?= site_url() ?>">Beranda</a><span class="sep">/</span><span>Kontak Kami</span>
    </nav>
    <span class="eyebrow eyebrow-light">Kontak</span>
    <h1>Kontak Kami</h1>
    <p class="page-head-sub">Hubungi kami untuk pertanyaan, penawaran, atau kebutuhan produk Anda.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="row g-4">
      <div class="col-12 col-lg-5">
        <div class="row g-3">
          <div class="col-12">
            <div class="contact-card">
              <span class="contact-icon"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></span>
              <div>
                <b>Alamat</b>
                <p><?= e($cfg['address']) ?></p>
                <a class="small" href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($cfg['address']) ?>" target="_blank" rel="noopener">Buka di Google Maps</a>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="contact-card">
              <span class="contact-icon"><svg width="21" height="21" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg></span>
              <div>
                <b>WhatsApp</b>
                <p><?= e($cfg['whatsapp']) ?></p>
                <a class="small" href="<?= e(wa_link($cfg['whatsapp'], 'Halo '.$cfg['company_name'].', saya ingin bertanya.')) ?>" target="_blank" rel="noopener">Chat sekarang</a>
              </div>
            </div>
          </div>
          <?php if ($cfg['email'] !== ''): ?>
          <div class="col-12">
            <div class="contact-card">
              <span class="contact-icon"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
              <div>
                <b>Email</b>
                <p><?= e($cfg['email']) ?></p>
                <a class="small" href="mailto:<?= e($cfg['email']) ?>">Kirim email</a>
              </div>
            </div>
          </div>
          <?php endif; ?>
          <?php if ($cfg['work_hours'] !== ''): ?>
          <div class="col-12">
            <div class="contact-card">
              <span class="contact-icon"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
              <div>
                <b>Jam Operasional</b>
                <p class="mb-0"><?= nl2br(e($cfg['work_hours'])) ?></p>
              </div>
            </div>
          </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-12 col-lg-7">
        <div class="form-card">
          <span class="eyebrow">Kirim Pesan</span>
          <h2 class="h3 mb-2">Ada pertanyaan? Sampaikan kepada kami.</h2>
          <p class="text-muted mb-4">Isi formulir di bawah ini, kami akan segera menghubungi Anda kembali.</p>
          <?php if ($this->session->flashdata('ok')): ?><div class="alert alert-success"><?= e($this->session->flashdata('ok')) ?></div><?php endif; ?>
          <?php if ($errors): ?><div class="alert alert-danger"><?= $errors ?></div><?php endif; ?>
          <?= form_open('kontak-kami') ?>
            <div class="row g-3">
              <div class="col-12 col-md-6">
                <label class="form-label" for="name">Nama</label>
                <input class="form-control" id="name" name="name" value="<?= set_value('name') ?>" required maxlength="100" autocomplete="name" placeholder="Nama lengkap">
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label" for="phone">WhatsApp / Telepon</label>
                <input class="form-control" id="phone" name="phone" inputmode="tel" value="<?= set_value('phone') ?>" required maxlength="30" autocomplete="tel" placeholder="08xx-xxxx-xxxx">
              </div>
              <div class="col-12">
                <label class="form-label" for="email">Email <span class="text-muted fw-normal">(opsional)</span></label>
                <input class="form-control" id="email" type="email" name="email" value="<?= set_value('email') ?>" maxlength="100" autocomplete="email" placeholder="nama@email.com">
              </div>
              <div class="col-12">
                <label class="form-label" for="message">Pesan</label>
                <textarea class="form-control" id="message" name="message" rows="4" required maxlength="2000" placeholder="Tulis kebutuhan atau pertanyaan Anda..."><?= set_value('message') ?></textarea>
              </div>
              <div class="d-none" aria-hidden="true"><input name="website" tabindex="-1" autocomplete="off"></div>
              <div class="col-12">
                <button class="btn btn-mds w-100" type="submit">
                  Kirim Pesan
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4 20-7Z"/><path d="M22 2 11 13"/></svg>
                </button>
              </div>
            </div>
          <?= form_close() ?>
        </div>
      </div>
    </div>
    <div class="map-wrap mt-4 mt-lg-5">
      <iframe src="https://www.google.com/maps?q=<?= urlencode($cfg['address']) ?>&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Lokasi <?= e($cfg['company_name']) ?>"></iframe>
      <div class="map-foot">
        <span><?= e($cfg['address']) ?></span>
        <a class="link-arrow" href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($cfg['address']) ?>" target="_blank" rel="noopener">Petunjuk arah</a>
      </div>
    </div>
  </div>
</section>
