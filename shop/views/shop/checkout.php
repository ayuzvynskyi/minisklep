<?php
/** @var array $model */
/** @var bool $success */
?>
<div class="container mt-5">
    <h1>Formularz zamówienia</h1>

    <?php if ($success): ?>
        <div class="alert alert-success">
            Dziękujemy <?= htmlspecialchars($model['name']) ?>! Twoje zamówienie zostało przyjęte.
        </div>
        <a href="index.php?r=shop/index" class="btn btn-primary">Powrót do sklepu</a>
    <?php else: ?>
        <div class="card shadow-sm p-4">
            <form method="post">
                <div class="mb-3">
                    <label>Imię i nazwisko</label>
                    <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($model['name']) ?>">
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($model['email']) ?>">
                </div>
                <button type="submit" class="btn btn-success w-100">Wyślij zamówienie</button>
            </form>
        </div>
    <?php endif; ?>
</div>
