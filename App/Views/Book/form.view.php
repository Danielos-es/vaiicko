<?php
/** @var \App\Models\Book $book */
/** @var bool $editing */
/** @var \App\Models\Author[] $authors */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<h1><?= $editing ? 'Upraviť knihu' : 'Pridať knihu' ?></h1>
<p class="lead">Vyplňte základné údaje knihy.</p>
<?php if ($errors): ?>
  <div class="form-errors" role="alert">
    <strong>Formulár obsahuje chyby:</strong>
    <ul><?php foreach ($errors as $error): ?><li><?= $e($error) ?></li><?php endforeach; ?></ul>
  </div>
<?php endif; ?>
<form class="book-form" method="post" action="<?= $e($link->url('book.save')) ?>">
  <input type="hidden" name="csrf_token" value="<?= $e(\App\Security\Csrf::token()) ?>">
  <?php if ($editing): ?><input type="hidden" name="id" value="<?= $e($book->id) ?>"><?php endif; ?>
  <div><label for="title">Názov knihy</label><input id="title" name="title" type="text" maxlength="200" required value="<?= $e($book->title) ?>"></div>
  <div><label for="authorId">Autor</label><select id="authorId" name="authorId" required>
    <option value="">Vyberte autora</option>
    <?php foreach ($authors as $author): ?><option value="<?= $e($author->id) ?>" <?= $book->authorId === (int)$author->id ? 'selected' : '' ?>><?= $e($author->name) ?></option><?php endforeach; ?>
  </select>
  <?php if (!$authors): ?><p>Najprv <a href="<?= $e($link->url('author.create')) ?>">pridajte autora</a>.</p><?php endif; ?></div>
  <div><label for="genre">Žáner</label><input id="genre" name="genre" type="text" maxlength="80" required value="<?= $e($book->genre) ?>"></div>
  <div><label for="year">Rok vydania</label><input id="year" name="publishedYear" type="number" min="1" max="<?= (int)date('Y') + 5 ?>" required value="<?= $book->publishedYear > 0 ? $e($book->publishedYear) : '' ?>"></div>
  <div><label for="description">Stručný opis</label><textarea id="description" name="description" rows="5" maxlength="3000"><?= $e($book->description) ?></textarea></div>
  <div class="form-actions"><button class="search-button" type="submit"><?= $editing ? 'Uložiť zmeny' : 'Pridať knihu' ?></button><a class="action-link" href="<?= $e($link->url('home.katalog')) ?>">Zrušiť</a></div>
</form>
