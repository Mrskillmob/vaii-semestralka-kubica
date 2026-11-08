<?php
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="container">
    <nav class="breadcrumbs" aria-label="Drobečková navigácia"><a href="<?= $link->url('home.index') ?>">Domov</a><span aria-hidden="true">/</span><span>Katalóg produktov</span></nav>
    <div class="catalog-heading"><div><p class="eyebrow">NAŠA PONUKA</p><h1>Katalóg produktov</h1><p class="muted">Vyberte si z elektroniky a počítačového príslušenstva.</p></div><span class="count-pill">6 produktov</span></div>
    <div class="page-layout catalog-layout">
      <aside class="sidebar filter-panel" id="filtre" aria-labelledby="filter-title">
        <h2 id="filter-title">Filtre</h2>
        <form action="<?= $link->url('catalog.index') ?>" method="get">
          <fieldset><legend>Kategória</legend>
            <label class="check-row"><input type="checkbox" name="category" value="notebooky"> Notebooky</label>
            <label class="check-row"><input type="checkbox" name="category" value="monitory"> Monitory</label>
            <label class="check-row"><input type="checkbox" name="category" value="klavesnice"> Klávesnice</label>
            <label class="check-row"><input type="checkbox" name="category" value="mysi"> Myši</label>
          </fieldset>
          <fieldset id="cena"><legend>Cena (€)</legend><div class="price-inputs"><label>Od<input type="number" name="min" min="0" placeholder="0"></label><label>Do<input type="number" name="max" min="0" placeholder="1500"></label></div></fieldset>
          <fieldset><legend>Dostupnosť</legend><label class="check-row"><input type="checkbox" name="stock" value="1"> Len skladom</label></fieldset>
          <button class="primary-button full-width" type="submit">Použiť filtre</button>
          <p class="form-note">Ukážka rozloženia; filtrovanie bude funkčné v ďalších etapách.</p>
        </form>
      </aside>
      <main id="main-content" class="page-main catalog-main">
        <section class="toolbar" aria-label="Vyhľadávanie a triedenie">
          <form class="catalog-search" role="search" action="<?= $link->url('catalog.index') ?>" method="get"><label class="sr-only" for="catalog-query">Vyhľadávanie produktu</label><input id="catalog-query" type="search" name="q" placeholder="Názov produktu…"><button type="submit">Hľadať</button></form>
          <div class="sort-wrap"><label for="sort">Zoradiť:</label><select id="sort" name="sort"><option>Odporúčané</option><option>Cena: od najnižšej</option><option>Cena: od najvyššej</option><option>Názov A–Z</option></select></div>
        </section>
        <section class="product-grid" aria-label="Produkty">
          <article class="product-card"><div class="product-visual"><div class="device laptop" aria-hidden="true"><span></span></div></div><div class="product-info"><p class="product-category">Notebooky</p><h2>Herný notebook 15,6″</h2><p class="product-meta">Výkonný notebook na prácu aj hry</p><div class="product-bottom"><strong>1 199,00 €</strong><span class="outline-button" aria-disabled="true">Detail</span></div></div></article>
          <article class="product-card"><div class="product-visual"><div class="device monitor" aria-hidden="true"><span></span></div></div><div class="product-info"><p class="product-category">Monitory</p><h2>Monitor 27″ QHD</h2><p class="product-meta">Ostrý obraz a vysoká obnovovacia frekvencia</p><div class="product-bottom"><strong>249,00 €</strong><span class="outline-button" aria-disabled="true">Detail</span></div></div></article>
          <article class="product-card"><div class="product-visual"><div class="device keyboard" aria-hidden="true"><span></span></div></div><div class="product-info"><p class="product-category">Klávesnice</p><h2>Mechanická klávesnica</h2><p class="product-meta">Podsvietená klávesnica na každodenné použitie</p><div class="product-bottom"><strong>89,90 €</strong><span class="outline-button" aria-disabled="true">Detail</span></div></div></article>
          <article class="product-card"><div class="product-visual"><div class="device mouse" aria-hidden="true"><span></span></div></div><div class="product-info"><p class="product-category">Myši</p><h2>Bezdrôtová herná myš</h2><p class="product-meta">Presný senzor a ergonomické telo</p><div class="product-bottom"><strong>59,90 €</strong><span class="outline-button" aria-disabled="true">Detail</span></div></div></article>
          <article class="product-card"><div class="product-visual"><div class="device headphones" aria-hidden="true"><span></span></div></div><div class="product-info"><p class="product-category">Príslušenstvo</p><h2>Bezdrôtové slúchadlá</h2><p class="product-meta">Pohodlie a čistý zvuk pri počúvaní</p><div class="product-bottom"><strong>79,90 €</strong><span class="outline-button" aria-disabled="true">Detail</span></div></div></article>
          <article class="product-card"><div class="product-visual"><div class="device storage" aria-hidden="true"><span>SSD</span></div></div><div class="product-info"><p class="product-category">Úložiská</p><h2>SSD disk 1 TB</h2><p class="product-meta">Rýchle úložisko pre počítač</p><div class="product-bottom"><strong>94,90 €</strong><span class="outline-button" aria-disabled="true">Detail</span></div></div></article>
        </section>
        <div class="pagination-row"><p>Zobrazené produkty: 1–6 z 6</p><nav class="pagination" aria-label="Stránkovanie"><span aria-current="page">1</span><a aria-disabled="true">2</a><a aria-disabled="true">3</a><a aria-disabled="true">›</a></nav></div>
      </main>
    </div>
  </div>
