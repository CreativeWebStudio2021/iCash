<?php
declare(strict_types=1);

function apej_banner_slug(): string
{
    return 'pos-e-scontrini-il-fisco-mette-al-bando-i-software-velocizzatori';
}

function render_banner_apej(bool $linked): void
{
    $href = '/aggiornamento/' . apej_banner_slug();
    $tag = $linked ? 'a' : 'figure';
    $class = 'apej-banner' . ($linked ? ' apej-banner-full' : '');
    $attr = $linked
        ? ' href="' . e($href) . '" title="Pos e scontrini: il fisco mette al bando i software velocizzatori"'
        : '';
    ?>
    <<?= $tag ?> class="<?= e($class) ?>"<?= $attr ?>>
      <span class="apej-banner-photo">
        <img src="/assets/img/banner/ape-j-rt.png" alt="Registratore telematico RCH APE J RT, con emblema RT e scontrino digitale" width="1024" height="768">
      </span>
      <span class="apej-banner-copy">
        <span class="apej-kicker">APE J RT</span>
        <strong class="apej-stop">Stop ai velocizzatori</strong>
        <?php if ($linked): ?>
          <span class="apej-cta">Leggi l’aggiornamento</span>
        <?php endif; ?>
      </span>
    </<?= $tag ?>>
    <?php
}
