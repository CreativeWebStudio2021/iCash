<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/config.php';
$page = 'assistenza';
$title = 'Assistenza registratori di cassa a Ciampino e Roma | iCash';
$description = 'Assistenza tecnica su registratori telematici RCH, Custom ed Epson, POS e casse automatiche. Sede a Ciampino, interventi a Roma e provincia.';
$canonicalPath = '/assistenza';
$waAssistenza = wa_link('Buongiorno, ho bisogno di assistenza tecnica su un sistema di cassa.');
require __DIR__ . '/inc/header.php';
?>
<?php render_pagetitle('Assistenza registratori di cassa a Ciampino e Roma', 'Quando il punto cassa si ferma, ci pensiamo noi.', [['Home', '/'], ['Assistenza', null]], 'assistenza'); ?>

<section class="section">
  <div class="wrap news-detail-layout">
  <div class="prose assist-copy">
    <p>Un registratore di cassa fermo blocca le vendite e l’invio dei corrispettivi. iCash segue l’assistenza tecnica dei punti cassa: <a href="/landing/registratori-telematici" title="Registratori di cassa telematici">registratori telematici</a>, POS, stampanti, <a href="/landing/bar-ristoranti" title="Cassa e gestionale per bar e ristoranti">palmari per le comande</a>, cassetti e casse automatiche. Dalla sede di Ciampino interveniamo a Roma e in provincia, con le condizioni concordate nel contratto.</p>

    <h2 class="section-title-sm">Cosa copre l’assistenza</h2>
    <ul class="pair-list">
      <li><strong>Registratori telematici</strong>: guasti, errori di stampa, blocchi nell’invio dei corrispettivi, aggiornamenti del software fiscale.</li>
      <li><strong>Sistemi POS e gestionali</strong>: configurazione, reparti e listini, collegamento con stampanti e periferiche.</li>
      <li><strong>Stampanti e palmari comande</strong>: stampanti fiscali e di servizio, terminali per la sala, collegamento al gestionale.</li>
      <li><strong>Cassetti e casse automatiche</strong>: cassetti portavalori e moduli per la gestione automatica del contante.</li>
      <li><strong>Installazione e configurazione</strong>: messa in servizio di apparecchi nuovi o sostitutivi, con prova insieme a chi userà la cassa.</li>
    </ul>
    <p>Il perimetro di ogni contratto, gli orari e le modalità d’intervento si definiscono in fase di proposta.</p>

    <h2 class="section-title-sm">Assistenza registratori di cassa RCH, Custom ed Epson</h2>
    <p>Interveniamo sui marchi che trattiamo da anni: RCH, Custom, Epson e le casse automatiche Cashmatic. Sui registratori RCH, dalla linea <a href="/prodotto/rch-onda" title="Scheda RCH Onda RT">Onda RT</a> ai modelli touch come <a href="/prodotto/rch-ape3" title="Scheda RCH APE 3 RT">APE 3 RT</a>, seguiamo configurazione, aggiornamenti e riparazioni. Lo stesso vale per i registratori Custom ed Epson del nostro catalogo.</p>
    <p>I marchi restano dei rispettivi titolari.</p>
    <ul class="brands brands-open">
      <li><img src="/assets/img/marchi/rch.png" alt="Logo RCH" title="RCH" width="220" height="80"></li>
      <li><img src="/assets/img/marchi/custom.png" alt="Logo Custom" title="Custom" width="220" height="48"></li>
      <li><img src="/assets/img/marchi/epson.png" alt="Logo Epson" title="Epson" width="220" height="48"></li>
      <li><img src="/assets/img/marchi/cashmatic.png" alt="Logo Cashmatic" title="Cashmatic" width="220" height="48"></li>
    </ul>

    <h2 class="section-title-sm">Verificazione periodica del registratore telematico</h2>
    <p>Il registratore telematico va sottoposto a verificazione periodica ogni due anni, da parte di un tecnico abilitato. Ti aiutiamo a tenere sotto controllo la scadenza e a organizzare l’intervento, così il registratore resta sempre in regola.</p>

    <h2 class="section-title-sm">Dove interveniamo</h2>
    <p>La sede è a Ciampino, in Via Giacomo Brodolini 33. Da qui seguiamo negozi, bar, ristoranti, farmacie e supermercati di Roma e provincia. Per le attività nel resto d’Italia le modalità dell’assistenza si concordano nel contratto.</p>

    <h2 class="section-title-sm">Come richiedere assistenza</h2>
    <p>Chiama il numero dell’assistenza, scrivici su WhatsApp o usa il modulo.</p>
    <p class="hero-actions">
      <a class="btn" data-track="phone" href="<?= e(tel_link(PHONE_PRIMARY)) ?>">Chiama l’assistenza</a>
      <a class="btn" data-track="whatsapp" href="<?= e($waAssistenza) ?>" target="_blank" rel="noopener">WhatsApp assistenza</a>
      <a class="btn btn-line" href="/contatti" title="Modulo contatti">Scrivi dal modulo</a>
    </p>
    <p>Per risolvere prima, tieni a portata di mano:</p>
    <ul class="pair-list">
      <li>marca e modello dell’apparecchio;</li>
      <li>cosa compare sul display o sullo scontrino;</li>
      <li>se il blocco riguarda la cassa, la stampante o il gestionale.</li>
    </ul>

    <h2 class="section-title-sm">Domande frequenti</h2>
    <p><strong>Fate assistenza anche su registratori acquistati altrove?</strong> Contattaci indicando marca e modello: ti diciamo come possiamo aiutarti.</p>
    <p><strong>Il registratore non invia i corrispettivi: cosa faccio?</strong> Non spegnere e riaccendere più volte l’apparecchio. Annota il messaggio che compare sul display e contattaci: verifichiamo connessione e stato del registratore.</p>
    <p><strong>Ogni quanto va fatta la verificazione periodica?</strong> Ogni due anni. La data della prossima scadenza è riportata sull’etichetta applicata al registratore dopo l’ultima verifica.</p>
    <p><strong>Posso avere assistenza e noleggio nello stesso contratto?</strong> Sì. <a href="/landing/registratori-telematici" title="Vendita e noleggio di registratori telematici">Vendita o noleggio</a> si possono abbinare all’assistenza: le condizioni sono nel preventivo.</p>
    <p><strong>Cosa succede se il registratore non si può riparare?</strong> Ti proponiamo un apparecchio sostitutivo, in vendita o a noleggio, e ci occupiamo di installazione e configurazione.</p>
  </div>
  <?php $sidebarExcludeSlug = ''; require __DIR__ . '/inc/sidebar-news.php'; ?>
  </div>
</section>

<section class="band">
  <div class="wrap band-inner">
    <div>
      <h2>Ti serve un preventivo sul punto cassa?</h2>
      <p>Vendita o noleggio, con installazione e assistenza. Nessun acquisto online.</p>
    </div>
    <a class="btn btn-light" href="/contatti" title="Contatti e preventivo">Richiedi un preventivo</a>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php';
