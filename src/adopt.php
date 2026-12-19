<?php require_once __DIR__ . '/config.php'; $msg = ''; $ok = false; $id = (int)($_GET['id'] ?? 0);
try { $q = db()->prepare('SELECT * FROM pets WHERE id = ?'); $q->execute([$id]); $pet = $q->fetch(); } catch (Throwable $x) { $pet = false; $err = true; }
if ($pet && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $n = trim($_POST['name'] ?? ''); $m = trim($_POST['email'] ?? ''); $t = trim($_POST['message'] ?? '');
  if (!csrf_ok()) $msg = 'The form expired. Reload and send again.';
  elseif (mb_strlen($n) < 2 || mb_strlen($n) > 60) $msg = 'Enter your name (2 to 60 characters).';
  elseif (!filter_var($m, FILTER_VALIDATE_EMAIL)) $msg = 'Enter a valid email address.';
  elseif (mb_strlen($t) < 10 || mb_strlen($t) > 500) $msg = 'Write 10 to 500 characters about your home.';
  else try { db()->prepare('INSERT INTO inquiries (pet_id,name,email,message) VALUES (?,?,?,?)')->execute([$id, $n, $m, $t]); $ok = true; $msg = "Message sent, $n. The shelter will email you."; }
  catch (Throwable $x) { $msg = 'We could not send your message. Try again shortly.'; }
}
$title = $pet ? $pet['name'] : 'Pet not found'; require __DIR__ . '/components/header.php';
if (!$pet): ?><p class="msg bad"><?= !empty($err) ? 'The database is unavailable.' : 'That pet is no longer listed.' ?> <a href="/pets.php">See all pets</a></p>
<?php else: ?><h2><?= e($pet['name']) ?> <small><?= e($pet['breed']) ?>, <?= (int)$pet['age_years'] ?> yr, <?= e($pet['status']) ?></small></h2><p><?= e($pet['about']) ?></p>
<?php if ($msg): ?><p class="msg <?= $ok ? 'good' : 'bad' ?>"><?= e($msg) ?></p><?php endif ?>
<form method="post"><input type="hidden" name="t" value="<?= e(csrf()) ?>"><label>Your name<input name="name" required maxlength="60"></label>
<label>Email<input type="email" name="email" required maxlength="120"></label><label>Tell us about your home<textarea name="message" required rows="4" maxlength="500"></textarea></label>
<button class="btn">Send message to the shelter</button></form><?php endif;
require __DIR__ . '/components/footer.php';
