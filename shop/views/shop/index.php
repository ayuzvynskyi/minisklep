<?php
/** @var array $products */
/** @var int $cartCount */
?>
<div class="container mt-5">
    <h1>Sklep – produkty</h1>
    <div class="text-end mb-3">
        <a href="index.php?r=shop/cart" class="btn btn-primary">
            Koszyk (<?= $cartCount ?>)
        </a>
    </div>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($products as $id => $p): ?>
        <div class="col">
            <div class="card h-100 shadow-sm border-0">
                <img src="<?= $p['img'] ?>" class="card-img-top" alt="<?= $p['name'] ?>">
                <div class="card-body">
                    <h5 class="card-title"><?= $p['name'] ?></h5>
                    <p class="card-text"><strong>Cena:</strong> <?= $p['price'] ?> PLN</p>
                    <a href="index.php?r=shop/add&id=<?= $id ?>" class="btn btn-success w-100">Dodaj do koszyka</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
.card:hover {
    transform: translateY(-5px);
    transition: 0.3s;
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}
</style>
