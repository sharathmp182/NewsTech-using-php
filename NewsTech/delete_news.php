<?php
include 'db.php';
admin_only();

$id = (int) $_GET['id'];

// Step 2: the admin clicked "Yes, delete"
if (isset($_GET['confirm']) && $_GET['confirm'] == "yes") {
    mysqli_query($conn, "DELETE FROM news WHERE id = $id");
    header("Location: manage_news.php");
    exit;
}

// Step 1: ask "are you sure?"
$result = mysqli_query($conn, "SELECT * FROM news WHERE id = $id");
$row = mysqli_fetch_assoc($result);

top("Delete News - NewsTech");
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <?php if (!$row) { ?>
                        <p>News not found.</p>
                        <a href="manage_news.php" class="btn btn-secondary">Back</a>
                    <?php } else { ?>
                        <h4 class="mb-3">Delete this news?</h4>
                        <p><strong><?php echo clean($row['title']); ?></strong></p>
                        <a href="delete_news.php?id=<?php echo $id; ?>&confirm=yes" class="btn btn-danger">Yes, delete</a>
                        <a href="manage_news.php" class="btn btn-secondary">No, go back</a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php bottom(); ?>
