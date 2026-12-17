<?php
declare(strict_types=1);

require_once __DIR__ . '/prodotti.php';
require_once __DIR__ . '/aggiornamenti.php';

$altri = aggiornamenti_altri((string) ($sidebarExcludeSlug ?? ''), 5);
$evidenza = prodotti_evidenza();
?>
<aside class="news-sidebar">
  <section class="news-side-block">
    <h2>Ultimi aggiornamenti</h2>
    <?php if ($altri === []): ?>
      <p class="news-side-empty">Nessun altro articolo.</p>
    <?php else: ?>
      <ul class="news-side-list">
        <?php foreach ($altri as $a): ?>
          <li>
            <a href="/aggiornamento/<?= e((string) $a['slug']) ?>" title="<?= e((string) $a['titolo']) ?>">
              <time datetime="<?= e((string) $a['data_pub']) ?>"><?= e(aggiornamento_data_label((string) $a['data_pub'])) ?></time>
              <strong><?= e((string) $a['titolo']) ?></strong>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <a class="text-link" href="/aggiornamenti">Vedi tutti</a>
  </section>

  <section class="news-side-block">
    <h2>Prodotti in evidenza</h2>
    <?php if ($evidenza === []): ?>
      <p class="news-side-empty">Nessun prodotto in evidenza.</p>
    <?php else: ?>
      <ul class="news-side-products">
        <?php foreach ($evidenza as $p):
            $label = prodotto_label($p);
            ?>
          <li>
            <a href="/prodotto/<?= e((string) $p['id']) ?>" title="Scheda <?= e($label) ?>">
              <?php if (!empty($p['image'])): ?>
                <img src="<?= e((string) $p['image']) ?>" alt="<?= e((string) ($p['alt'] ?? $label)) ?>" width="72" height="54" loading="lazy">
              <?php endif; ?>
              <span>
                <em><?= e((string) $p['brand']) ?></em>
                <strong><?= e((string) $p['model']) ?></strong>
              </span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <a class="text-link" href="/prodotti">Catalogo completo</a>
  </section>
</aside>
