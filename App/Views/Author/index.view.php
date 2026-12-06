<?php
/** @var \App\Models\Author[] $authors */
/** @var array<int,int> $bookCounts */
/** @var string $message */
/** @var \Framework\Support\LinkGenerator $link */
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<h1>Autori</h1>
<p class="lead">Správa autorov kníh v katalógu.</p>
<?php if ($message): ?><p class="form-errors" role="alert"><?= $e($message) ?></p><?php endif; ?>
<?php if (\App\Security\Access::isAdmin($user)): ?>
<p><a class="action-link primary" href="<?= $e($link->url('author.create')) ?>">+ Pridať autora</a></p>
<?php endif; ?>
<section class="book-list" aria-label="Zoznam autorov">
<?php foreach ($authors as $author): ?>
  <article class="book-card author-card">
    <div class="book-info">
      <h2><?= $e($author->name) ?></h2>
      <p class="book-meta">Počet kníh: <?= $bookCounts[$author->id] ?? 0 ?></p>
      <?php if ($author->biography !== ''): ?><p class="book-description"><?= nl2br($e($author->biography)) ?></p><?php endif; ?>
      <?php if (\App\Security\Access::isAdmin($user)): ?>
      <div class="book-actions">
        <a class="action-link" href="<?= $e($link->url('author.edit', ['id' => $author->id])) ?>">Upraviť</a>
        <?php if (($bookCounts[$author->id] ?? 0) === 0): ?>
          <form method="post" action="<?= $e($link->url('author.delete')) ?>">
            <input type="hidden" name="csrf_token" value="<?= $e(\App\Security\Csrf::token()) ?>">
            <input type="hidden" name="id" value="<?= $e($author->id) ?>">
            <button type="submit" class="delete-button">Odstrániť</button>
          </form>
        <?php else: ?><span class="book-meta">Pred odstránením presuňte knihy k inému autorovi.</span><?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
  </article>
<?php endforeach; ?>
<?php if (!$authors): ?><p>Zatiaľ nebol pridaný žiadny autor.</p><?php endif; ?>
</section>
