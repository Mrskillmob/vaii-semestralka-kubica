<?php
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="container">
    <nav class="breadcrumbs" aria-label="Drobečková navigácia">
      <a href="<?= $link->url('home.index') ?>">Domov</a><span aria-hidden="true">/</span><span>Rozloženie aplikácie</span>
    </nav>
    <div class="page-layout">
      <aside class="sidebar" aria-labelledby="sidebar-title">
        <h2 id="sidebar-title">Bočný panel</h2>
        <p class="muted small">Miesto na navigáciu a filtre.</p>
        <ul class="sidebar-links">
          <li><a href="<?= $link->url('catalog.index') ?>#filtre">Kategórie <span aria-hidden="true">›</span></a></li>
          <li><a href="<?= $link->url('catalog.index') ?>#cena">Cenový rozsah <span aria-hidden="true">›</span></a></li>
          <li><a href="<?= $link->url('catalog.index') ?>">Dostupnosť <span aria-hidden="true">›</span></a></li>
          <li><a href="<?= $link->url('catalog.index') ?>">Ďalšie filtre <span aria-hidden="true">›</span></a></li>
        </ul>
      </aside>
      <main id="main-content" class="page-main">
        <section class="section-heading" aria-labelledby="page-title">
          <p class="eyebrow">ZÁKLADNÁ ŠABLÓNA</p>
          <h1 id="page-title">Názov aplikačnej stránky</h1>
          <p class="muted">Toto je základné rozloženie aplikácie ElectroShop integrované do frameworku Vaííčko.</p>
        </section>
        <section class="placeholder-area" aria-labelledby="content-title">
          <div class="placeholder-icon" aria-hidden="true">▦</div>
          <h2 id="content-title">Hlavná obsahová oblasť</h2>
          <p>Na tomto mieste sa podľa aktuálnej stránky zobrazí katalóg produktov, detail produktu, nákupný košík, objednávky alebo administrácia.</p>
          <div class="placeholder-cards" aria-hidden="true"><div></div><div></div><div></div></div>
          <a class="primary-button" href="<?= $link->url('catalog.index') ?>">Pozrieť katalóg produktov →</a>
        </section>
      </main>
    </div>
  </div>

<div id="o-aplikacii" class="sr-only">O aplikácii ElectroShop</div>
<div id="informacie" class="sr-only">Informácie o semestrálnom projekte</div>
