<?php
/** @var \App\Models\Author $author */
/** @var bool $editing */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<h1><?= $editing ? 'Upraviť autora' : 'Pridať autora' ?></h1>
<p class="lead">Zadajte meno a stručný životopis autora.</p>
<?php if ($errors): ?><div class="form-errors" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= $e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="book-form" method="post" action="<?= $e($link->url('author.save')) ?>">
  <input type="hidden" name="csrf_token" value="<?= $e(\App\Security\Csrf::token()) ?>">
  <?php if ($editing): ?><input type="hidden" name="id" value="<?= $e($author->id) ?>"><?php endif; ?>
  <div><label for="name">Meno autora</label><input type="text" id="name" name="name" required maxlength="150" value="<?= $e($author->name) ?>"></div>
  <div><label for="biography">Životopis</label><textarea id="biography" name="biography" rows="6" maxlength="3000"><?= $e($author->biography) ?></textarea></div>
  <div class="form-actions"><button class="search-button" type="submit"><?= $editing ? 'Uložiť zmeny' : 'Pridať autora' ?></button><a class="action-link" href="<?= $e($link->url('author.index')) ?>">Zrušiť</a></div>
</form>
