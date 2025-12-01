<p><?=$totalMessages?> messages have been delivered to the Student Forum.</p>

<?php foreach($messages as $message): ?>
    <blockquote>

    <br /><?=htmlspecialchars($message['messagetext'],ENT_QUOTES,'UTF-8')?>

    <form action="deletemessage.php" method="post">
        <input type="hidden" name="id" value="<?=$message['id']?>">
        <input class="btn-delete" type="submit" value="Delete">
    </form>
    </blockquote>
    <?php endforeach;?>