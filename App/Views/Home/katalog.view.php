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
  <p><a class="action-link primary" href="<?= $e($link->url('book.create')) ?>">+ Pridať knihu</a></p>
  <div class="book-list">
    <?php foreach ($books as $book): ?>
      <article class="book-card">
        <div class="cover-placeholder" role="img" aria-label="Zástupná obálka knihy <?= $e($book->title) ?>"><span aria-hidden="true">▤</span><small>Obálka</small></div>
        <div class="book-info">
          <h3><?= $e($book->title) ?></h3>
          <p class="author"><?= $e($authorNames[$book->authorId] ?? 'Neznámy autor') ?></p>
          <div class="book-meta"><span class="genre-tag"><?= $e($book->genre) ?></span><span><?= $e($book->publishedYear) ?></span></div>
          <?php if ($book->description !== ''): ?><p class="book-description"><?= $e($book->description) ?></p><?php endif; ?>
          <div class="book-actions">
            <a class="action-link" href="<?= $e($link->url('book.edit', ['id' => $book->id])) ?>">Upraviť</a>
            <form method="post" action="<?= $e($link->url('book.delete')) ?>">
              <input type="hidden" name="id" value="<?= $e($book->id) ?>">
              <button class="delete-button" type="submit">Odstrániť</button>
            </form>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
    <?php if (!$books): ?><p>Žiadne knihy nevyhovujú zadaným kritériám.</p><?php endif; ?>
  </div>
</section>
