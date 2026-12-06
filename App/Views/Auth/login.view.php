<?php
/** @var string $message */
/** @var string $csrfToken */
/** @var \Framework\Support\LinkGenerator $link */
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<h1>Prihlásenie</h1>
<p class="lead">Prihláste sa do svojho účtu Booklist.</p>
<?php if ($message): ?><p class="form-errors" role="alert"><?= $e($message) ?></p><?php endif; ?>
<form class="book-form" method="post" action="<?= $e($link->url('auth.login')) ?>">
  <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
  <div><label for="username">Prihlasovacie meno</label><input id="username" name="username" autocomplete="username" required maxlength="80"></div>
  <div><label for="password">Heslo</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
  <button class="search-button" type="submit">Prihlásiť sa</button>
</form>
<p>Nemáte účet? <a href="<?= $e($link->url('auth.register')) ?>">Registrujte sa</a>.</p>
