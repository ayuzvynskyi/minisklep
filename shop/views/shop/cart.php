<?php
/** @var array $cart */
/** @var array $products */
/** @var int $total */
?>
<div class="container mt-5">
    <h1>Koszyk</h1>
    <?php if (empty($cart)): ?>
        <div class="alert alert-info">Twój koszyk jest pusty.</div>
    <?php else: ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Produkt</th>
                    <th>Ilość</th>
                    <th>Cena</th>
                    <th>Akcja</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($cart as $id => $qty): ?>
                <tr>
                    <td><?= $products[$id]['name'] ?></td>
                    <td><?= $qty ?></td>
                    <td><?= $products[$id]['price'] * $qty ?> PLN</td>
                    <td>
                        <a href="index.php?r=shop/remove&id=<?= $id ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Czy na pewno chcesz usunąć ten produkt?');">Usuń</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <p class="h5">Razem: <?= $total ?> PLN</p>
        <a href="index.php?r=shop/index" class="btn btn-secondary">Kontynuuj zakupy</a>
        <a href="index.php?r=shop/checkout" class="btn btn-primary">Zamów teraz</a>
    <?php endif; ?>
</div>
