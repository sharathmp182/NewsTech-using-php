<?php
include 'db.php';
admin_only();
$message = "";

$id = (int) $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM news WHERE id = $id");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("News not found. <a href='manage_news.php'>Go back</a>");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $content = mysqli_real_escape_string($conn, trim($_POST['content']));
    $image_name = $row['image'];   // keep the old image unless a new one is chosen

    if ($_FILES['image']['name'] != "") {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = array("jpg", "jpeg", "png", "gif", "webp");

        if (!in_array($ext, $allowed)) {
            $message = "Only jpg, png, gif or webp images are allowed.";
        } else {
            $image_name = time() . "." . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], "images/" . $image_name);
        }
    }

    if ($message == "") {
        if ($title == "" || $content == "") {
            $message = "Please fill in the title and the news text.";
        } else {
            $image_name = mysqli_real_escape_string($conn, $image_name);
            mysqli_query($conn, "UPDATE news SET title = '$title', content = '$content', image = '$image_name' WHERE id = $id");
            header("Location: manage_news.php");
            exit;
        }
    }
}

top("Edit News - NewsTech");
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="mb-3">Edit News</h3>

                    <?php if ($message != "") { ?>
                        <div class="alert alert-danger"><?php echo $message; ?></div>
                    <?php } ?>

                    <form method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="<?php echo clean($row['title']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">News text</label>
                            <textarea name="content" rows="6" class="form-control" required><?php echo clean($row['content']); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Current image</label><br>
                            <?php if ($row['image'] != "") { ?>
                                <img src="images/<?php echo clean($row['image']); ?>" width="200" alt="news" class="mb-2"><br>
                            <?php } ?>
                            <label class="form-label">Choose a new image (optional)</label>
                            <input type="file" name="image" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary">Update News</button>
                        <a href="manage_news.php" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php bottom(); ?>
