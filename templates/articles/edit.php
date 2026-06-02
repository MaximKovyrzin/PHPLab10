<?php include __DIR__ . '/../header.php'; ?>

<h1>Редактирование статьи</h1>

<form method="post">
    <p>
        <label for="name">Название статьи</label><br>
        <input
            id="name"
            type="text"
            name="name"
            value="<?= htmlspecialchars($article->getName()) ?>"
        >
    </p>

    <p>
        <label for="text">Текст статьи</label><br>
        <textarea id="text" name="text" rows="8" cols="60"><?= htmlspecialchars($article->getText()) ?></textarea>
    </p>

    <button type="submit">Сохранить</button>
</form>

<?php include __DIR__ . '/../footer.php'; ?>