<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/prodotti.php';
$page = 'prodotti';
$title = 'Registratori di cassa, POS e casse automatiche | iCash';
$description = 'Catalogo iCash: registratori di cassa telematici RCH, Custom ed Epson, POS touch, palmari e casse automatiche Cashmatic. Vendita e noleggio.';
$canonicalPath = '/prodotti';
require __DIR__ . '/inc/header.php';
$cats = categorie();
?>
<?php render_pagetitle('Registratori di cassa, POS e casse automatiche', 'Il catalogo, senza carrello.', [['Home', '/'], ['Prodotti', null]], 'prodotti'); ?>
<section class="section catalog">
  <div class="wrap">
    <div class="prose">
      <p>In questo catalogo trovi i registratori di cassa telematici, i sistemi POS touch, le stampanti, i palmari per le comande e le casse automatiche che installiamo ogni giorno in negozi, bar e ristoranti. Ogni scheda descrive il prodotto e a chi è adatto; prezzi e condizioni arrivano con il preventivo, in vendita o a noleggio.</p>
      <p>Non sai da dove partire? Guarda le soluzioni per i <a href="/landing/registratori-telematici" title="Registratori di cassa telematici">registratori telematici</a> o per <a href="/landing/bar-ristoranti" title="Cassa e gestionale per bar e ristoranti">bar e ristoranti</a>, oppure scrivici su WhatsApp con marca e modello che ti interessano.</p>
      <p>Schede prodotto e preventivo, senza prezzi.</p>
      <h2 class="section-title-sm">Registratori di cassa RCH</h2>
      <p>RCH è un marchio italiano tra i più diffusi nei punti cassa ed è il più presente nel nostro catalogo. Proponiamo registratori di cassa RCH per ogni tipo di banco:</p>
      <ul class="pair-list">
        <li><strong>Compatti</strong>: <a href="/prodotto/rch-onda" title="Scheda RCH Onda RT">RCH Onda RT</a>, per negozi e bar con un solo punto cassa.</li>
        <li><strong>Touch</strong>: <a href="/prodotto/rch-ape3" title="Scheda RCH APE 3 RT">RCH APE 3 RT</a>, con doppio display e gestione di articoli e listini.</li>
        <li><strong>Stampanti fiscali</strong>: <a href="/prodotto/rch-print30" title="Scheda RCH Print! 3.0 RT">RCH Print! 3.0 RT</a> e <a href="/prodotto/rch-walle" title="Scheda RCH Wall-E MEC RT">RCH Wall-E MEC RT</a>, da collegare a PC POS o tablet.</li>
        <li><strong>Per la sala</strong>: <a href="/prodotto/rch-at15" title="Scheda RCH AT15 Slim">RCH AT15 Slim</a>, anche in versione con Print! 3.0 RT.</li>
      </ul>
      <p>Su tutti i registratori RCH che installiamo seguiamo configurazione, aggiornamenti e <a href="/assistenza" title="Assistenza registratori di cassa">assistenza</a>.</p>
    </div>
    <div class="filters" role="toolbar" aria-label="Filtra prodotti">
      <button type="button" class="chip is-on" data-filter="all">Tutti</button>
      <?php foreach ($cats as $key => $label): ?>
        <button type="button" class="chip" data-filter="<?= e($key) ?>"><?= e($label) ?></button>
      <?php endforeach; ?>
    </div>
    <div class="cards cards-soft product-grid" data-motion="stagger">
      <?php foreach (prodotti() as $p):
          $label = prodotto_label($p);
          $msg = "Buongiorno, vorrei ricevere un preventivo per il prodotto {$label}, che ho visto sul vostro sito.";
          ?>
        <article class="card soft product-card enter enter-up" id="<?= e($p['id']) ?>" data-cat="<?= e($p['category']) ?>" data-audience="<?= e(implode(' ', $p['audience'] ?? [])) ?>">
          <a href="/prodotto/<?= e((string) $p['id']) ?>" title="Scheda <?= e($label) ?>"><img src="<?= e((string) $p['image']) ?>" alt="<?= e((string) ($p['alt'] ?? $label)) ?>" title="<?= e((string) ($p['alt'] ?? $label)) ?>" width="640" height="480"></a>
          <p class="brand"><?= e((string) $p['brand']) ?> · <?= e($cats[$p['category']] ?? '') ?></p>
          <h2><a href="/prodotto/<?= e((string) $p['id']) ?>" title="Scheda <?= e($label) ?>"><?= e((string) $p['model']) ?></a></h2>
          <p><?= e(mb_strimwidth((string) $p['summary'], 0, 120, '…')) ?></p>
          <div class="product-actions">
            <a class="btn btn-small" href="/prodotto/<?= e((string) $p['id']) ?>" title="Apri la scheda di <?= e($label) ?>">Apri scheda prodotto</a>
            <a class="btn btn-small" data-track="whatsapp" href="<?= e(wa_link($msg)) ?>" target="_blank" rel="noopener">Chiedi preventivo su WhatsApp</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <p class="filter-empty" hidden>Nessun prodotto in questa categoria.</p>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php';
