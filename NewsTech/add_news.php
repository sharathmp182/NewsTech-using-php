<?php
include 'db.php';
admin_only();
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $content = mysqli_real_escape_string($conn, trim($_POST['content']));
    $image_name = "";

    // Upload the image if one was chosen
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
            mysqli_query($conn, "INSERT INTO news (title, content, image) VALUES ('$title', '$content', '$image_name')");
            header("Location: manage_news.php");
            exit;
        }
    }
}

top("Add News - NewsTech");
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="mb-3">Add News</h3>

                    <?php if ($message != "") { ?>
                        <div class="alert alert-danger"><?php echo $message; ?></div>
                    <?php } ?>

                    <form method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">News text</label>
                            <textarea name="content" rows="6" class="form-control" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-success">Save News</button>
                        <a href="admin.php" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php bottom(); ?>
