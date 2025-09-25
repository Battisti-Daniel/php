
<?php require('views/partials/head.php') ?>

<?php require('views/partials/nav.php') ?>

<?php require('views/partials/banner.php') ?>

<main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <?php

        foreach ($notes as $note) :
        ?>
        <ul>
            <li>
                <a href="/note?id=<?= $note['idNotes'] ?>" class="text-blue-500 hover:underline">
                    <?= htmlspecialchars($note['body']) ?>
                </a>
            </li>
        </ul>
        <?php endforeach;?>
        <p class="mb-6">
            <a href="/notes/create" class="text-blue-500 hover:underline">Criar Nota</a>
        </p>
    </div>
</main>

<?php require('views/partials/footer.php') ?>