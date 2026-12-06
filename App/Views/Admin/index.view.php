<?php
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<h1>Administrácia Booklist</h1>
<p class="lead">Vitajte, <?= $e($user->getName()) ?>. Tu môžete spravovať katalóg.</p>
<p><a class="action-link primary" href="<?= $e($link->url('book.create')) ?>">Pridať knihu</a></p>
<p><a class="action-link" href="<?= $e($link->url('author.create')) ?>">Pridať autora</a></p>
