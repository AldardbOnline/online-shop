<div class="container">
    <h1>Моя корзина</h1>
    <a href="/catalog">Вернуться в каталог</a>
    <hr>

    <?php if (count($cartItems) === 0): ?>
        <p>Ваша корзина пуста.</p>
    <?php else: ?>
        <?php foreach ($cartItems as $item): ?>
            <div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 10px; border-radius: 5px;">
                <strong><?php echo $item['name']; ?></strong><br>
                Цена: <?php echo $item['prise']; ?> руб.<br>
                Количество в корзине: <?php echo $item['amount']; ?> шт.
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>