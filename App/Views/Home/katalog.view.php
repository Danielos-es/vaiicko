<?php
/** @var \App\Models\Book[] $books */
/** @var string $q */
/** @var string $genre */
/** @var string $sort */
/** @var string[] $genres */
/** @var array<int,string> $authorNames */
/** @var \Framework\Support\LinkGenerator $link */
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<h1>Katalóg kníh</h1>
<p class="lead">Nájdite svoju ďalšiu obľúbenú knihu.</p>
<section class="filter-panel" aria-labelledby="filters-heading">
  <h2 id="filters-heading">Vyhľadávanie a filtre</h2>
  <form action="<?= $e($link->url('home.katalog')) ?>" method="get" role="search">
    <input type="hidden" name="c" value="home">
    <input type="hidden" name="a" value="katalog">
    <label class="visually-hidden" for="search">Hľadať podľa názvu alebo autora</label>
    <input id="search" name="q" type="search" placeholder="Hľadať podľa názvu alebo autora..." value="<?= $e($q) ?>">
    <div class="filter-grid">
      <div class="field"><label for="genre">Žáner</label>
        <select id="genre" name="genre">
          <option value="">Všetky žánre</option>
          <?php foreach ($genres as $item): ?>
            <option value="<?= $e($item) ?>" <?= $genre === $item ? 'selected' : '' ?>><?= $e($item) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field"><label for="sort">Zoradenie</label>
        <select id="sort" name="sort">
          <option value="title" <?= $sort === 'title' ? 'selected' : '' ?>>Názov A–Z</option>
          <option value="author" <?= $sort === 'author' ? 'selected' : '' ?>>Autor A–Z</option>
          <option value="year" <?= $sort === 'year' ? 'selected' : '' ?>>Rok vydania (najnovšie)</option>
        </select>
      </div>
    </div>
    <button class="search-button" type="submit">Hľadať</button>
  </form>
</section>
<section class="results" aria-labelledby="results-heading">
  <div class="results-heading">
    <h2 id="results-heading">Výsledky vyhľadávania</h2>
    <span>Nájdené knihy: <?= count($books) ?></span>
  </div>
  <?php if (\App\Security\Access::isAdmin($user)): ?>
  <p><a class="action-link primary" href="<?= $e($link->url('book.create')) ?>">+ Pridať knihu</a></p>
  <?php endif; ?>
  <section id="live-catalog-tools" class="live-filter-panel" aria-labelledby="live-filters-heading">
    <h3 id="live-filters-heading">Rýchly filter zobrazených kníh</h3>
    <p class="live-filter-help">Vyhľadáva a triedi knihy, ktoré sú už načítané nižšie. Hlavný formulár vyššie vyhľadáva v celej databáze.</p>
    <div class="live-filter-grid">
      <div class="live-filter-field">
        <label for="live-search">Názov alebo autor</label>
        <input id="live-search" type="search" placeholder="Filtrovať bez obnovenia stránky..." autocomplete="off">
      </div>
      <div class="live-filter-field">
        <label for="live-genre">Žáner</label>
        <select id="live-genre">
          <option value="">Všetky zobrazené žánre</option>
          <?php foreach ($genres as $item): ?>
            <option value="<?= $e($item) ?>"><?= $e($item) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="live-filter-field">
        <label for="live-sort">Zoradiť zobrazené knihy</label>
        <select id="live-sort">
          <option value="original">Pôvodné poradie</option>
          <option value="title">Názov A–Z</option>
          <option value="author">Autor A–Z</option>
          <option value="year-new">Najnovšie vydanie</option>
          <option value="year-old">Najstaršie vydanie</option>
        </select>
      </div>
    </div>
    <div class="live-filter-footer">
      <output id="live-count" aria-live="polite">Zobrazené knihy: <?= count($books) ?> z <?= count($books) ?></output>
      <button id="live-reset" type="button" disabled>Vymazať rýchly filter</button>
    </div>
  </section>
  <div id="catalog-book-list" class="book-list">
    <?php foreach ($books as $book): ?>
      <article class="book-card" data-year="<?= (int)$book->publishedYear ?>">
        <div class="cover-placeholder" role="img" aria-label="Zástupná obálka knihy <?= $e($book->title) ?>"><span aria-hidden="true">▤</span><small>Obálka</small></div>
        <div class="book-info">
          <h3><?= $e($book->title) ?></h3>
          <p class="author"><?= $e($authorNames[$book->authorId] ?? 'Neznámy autor') ?></p>
          <div class="book-meta"><span class="genre-tag"><?= $e($book->genre) ?></span><span><?= $e($book->publishedYear) ?></span></div>
          <?php if ($book->description !== ''): ?><p class="book-description"><?= $e($book->description) ?></p><?php endif; ?>
          <?php if (\App\Security\Access::isAdmin($user)): ?>
          <div class="book-actions">
            <a class="action-link" href="<?= $e($link->url('book.edit', ['id' => $book->id])) ?>">Upraviť</a>
            <form method="post" action="<?= $e($link->url('book.delete')) ?>">
              <input type="hidden" name="csrf_token" value="<?= $e(\App\Security\Csrf::token()) ?>">
              <input type="hidden" name="id" value="<?= $e($book->id) ?>">
              <button class="delete-button" type="submit">Odstrániť</button>
            </form>
          </div>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
    <?php if (!$books): ?><p>Žiadne knihy nevyhovujú zadaným kritériám.</p><?php endif; ?>
  </div>
  <p id="live-empty" class="live-empty" hidden>Žiadna zo zobrazených kníh nezodpovedá rýchlemu filtru.</p>
</section>
