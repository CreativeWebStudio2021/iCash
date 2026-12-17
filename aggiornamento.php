<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/prodotti.php';
require_once __DIR__ . '/inc/aggiornamenti.php';
require_once __DIR__ . '/inc/banner-apej.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$item = aggiornamento_by_slug($slug, true);
if ($item === null) {
    http_response_code(404);
    $page = 'aggiornamenti';
    $title = 'Aggiornamento non trovato | iCash';
    $description = 'L’articolo richiesto non è disponibile.';
    $canonicalPath = '/aggiornamenti';
    $robots = 'noindex,follow';
    require __DIR__ . '/inc/header.php';
    render_pagetitle('Aggiornamento non trovato', '', [['Home', '/'], ['Aggiornamenti', '/aggiornamenti'], ['Non trovato', null]], 'info');
    echo '<section class="section"><div class="wrap"><p><a href="/aggiornamenti" title="Aggiornamenti">Torna agli aggiornamenti</a></p></div></section>';
    require __DIR__ . '/inc/footer.php';
    exit;
}

$titolo = (string) $item['titolo'];
$metaTitle = trim((string) ($item['meta_title'] ?? ''));
$testo = (string) $item['testo'];
$img = trim((string) ($item['immagine'] ?? ''));
$isFisso = aggiornamento_is_fisso($item);
$dataLabel = $isFisso ? '' : aggiornamento_data_label((string) $item['data_pub']);
$page = 'aggiornamenti';
$title = ($metaTitle !== '' ? $metaTitle : $titolo) . ' | iCash';
$riassunto = trim((string) ($item['riassunto'] ?? ''));
$description = $riassunto !== '' ? $riassunto : aggiornamento_excerpt($testo, 155);
$canonicalPath = '/aggiornamento/' . rawurlencode((string) $item['slug']);
require __DIR__ . '/inc/header.php';

?>
<?php render_pagetitle($titolo, $dataLabel, [['Home', '/'], ['Aggiornamenti', '/aggiornamenti'], [$titolo, null]], 'info'); ?>
<section class="section">
  <?php if ((string) $item['slug'] === apej_banner_slug()): ?>
  <div class="wrap apej-wrap">
    <?php render_banner_apej(false); ?>
  </div>
  <?php endif; ?>
  <div class="wrap news-detail-layout">
    <article class="news-detail">
      <?php if ($img !== '' && !$isFisso): ?>
        <figure class="news-detail-cover">
          <img src="<?= e($img) ?>" alt="<?= e($titolo) ?>" width="960" height="540">
        </figure>
      <?php endif; ?>
      <?php if (!$isFisso): ?>
        <time class="news-detail-date" datetime="<?= e((string) $item['data_pub']) ?>"><?= e($dataLabel) ?></time>
      <?php endif; ?>
      <div class="news-detail-body">
        <?= rich_text_html($testo) ?>
      </div>
      <p class="news-detail-back">
        <a class="btn btn-line" href="/aggiornamenti" title="Tutti gli aggiornamenti">Tutti gli aggiornamenti</a>
        <a class="btn" href="/contatti" title="Contatti">Contattaci</a>
      </p>
    </article>

    <?php $sidebarExcludeSlug = (string) $item['slug']; require __DIR__ . '/inc/sidebar-news.php'; ?>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php';
