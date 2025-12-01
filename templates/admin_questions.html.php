<?php if (isset($totalQuestions)): ?>
    <p><?= $totalQuestions ?> questions have been submitted to the sutdent forum.</p>
<?php endif; ?>

    <form method="get" action="">
        <input type="text" name="search" placeholder="Search question or module..." 
            value="<?= htmlspecialchars($search ?? '', ENT_QUOTES) ?>">
        <input type="submit" name="submit" value="Search">
        <a class="btn-add" href="questions.php">Reset</a>
    </form>

<?php if (isset($countQuestions)): ?>
    <p><?= $countQuestions ?> questions found.</p>
<?php endif; ?>

<?php foreach($questions as $question): ?>
    <blockquote>
    <strong><em><?=htmlspecialchars($question['modulename'],ENT_QUOTES,'UTF-8')?></em></strong>
    <br /><?=htmlspecialchars($question['text'],ENT_QUOTES,'UTF-8')?>
    

    (by <a href="mailto:<?= htmlspecialchars($question['email'], ENT_QUOTES, 'UTF-8'); ?>">
    <?= htmlspecialchars($question['name'], ENT_QUOTES, 'UTF-8'); ?></a>)

    <br /><img height="100px" src="../image/<?=htmlspecialchars($question['image'], ENT_QUOTES, 'UTF-8'); ?>"/>
    

    <form class="action-buttons" action="deletequestion.php" method="post">
        <input type="hidden" name="id" value="<?=$question['id']?>">

        <a class="btn-edit" href="editquestion.php?id=<?=$question['id']?>">Edit</a>

        <input class="btn-delete" type="submit" value="Delete">
    </form>

    </blockquote>
    <?php endforeach;?>

<!-- Pagination with Arrow Buttons -->
<?php if ($totalPages > 1): ?>
    <div style="margin-top: 20px;">

        <!-- Previous Button -->
        <?php if ($page > 1): ?>
            <a class="btn-add" href="?page=<?= $page - 1 ?>&search=<?= urlencode($search ?? '') ?>">
               Previous
            </a>
        <?php endif; ?>

        <!-- Next Button -->
        <?php if ($page < $totalPages): ?>
            <a class="btn-add" href="?page=<?= $page + 1 ?>&search=<?= urlencode($search ?? '') ?>">
               Next
            </a>
        <?php endif; ?>

    </div>
<?php endif; ?>
