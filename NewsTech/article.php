<?php
include 'db.php';

// Get the news id from the address, for example article.php?id=1
$id = (int) $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM news WHERE id = $id");
$row = mysqli_fetch_assoc($result);

top("NewsTech - Article");
?>

<div class="container">
    <?php if (!$row) { ?>
        <div class="alert alert-danger">News not found.</div>
    <?php } else { ?>
        <div class="card">
            <?php if ($row['image'] != "") { ?>
                <img src="images/<?php echo clean($row['image']); ?>" class="card-img-top" alt="news image">
            <?php } ?>
            <div class="card-body">
                <h2 class="card-title"><?php echo clean($row['title']); ?></h2>
                <p class="text-muted"><small><?php echo $row['created_at']; ?></small></p>
                <p class="card-text"><?php echo nl2br(clean($row['content'])); ?></p>
            </div>
        </div>
    <?php } ?>
    <a href="index.php" class="btn btn-secondary mt-3">Back to home</a>
</div>

<?php bottom(); ?>
