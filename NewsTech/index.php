<?php
include 'db.php';

// Get all news, newest first
$result = mysqli_query($conn, "SELECT * FROM news ORDER BY id DESC");

// Numbers for the admin dashboard
$news_count = mysqli_num_rows($result);
$user_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users"));

top("NewsTech - Home");
?>

<div class="container">

    <?php if (isset($_SESSION['admin'])) { ?>
        <!-- ADMIN AREA: only the admin sees this part -->
        <div class="alert alert-warning">
            Logged in as admin: <strong><?php echo clean($_SESSION['admin']); ?></strong>.
            You can add, edit and delete news on this page.
        </div>

        <div class="row mb-4">
            <div class="col-6">
                <div class="card text-center">
                    <div class="card-body">
                        <h2><?php echo $news_count; ?></h2>
                        <p class="mb-0">Total news</p>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card text-center">
                    <div class="card-body">
                        <h2><?php echo $user_count; ?></h2>
                        <p class="mb-0">Registered users</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add news form (click "Add News" to open it) -->
        <details class="card mb-4">
            <summary class="card-header bg-success text-white" style="cursor:pointer;">+ Add News</summary>
            <div class="card-body">
                <form action="add_news.php" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">News text</label>
                        <textarea name="content" rows="5" class="form-control" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-success">Save News</button>
                </form>
            </div>
        </details>
    <?php } ?>

    <h1 class="mb-4">Latest News</h1>

    <div class="row">
        <?php mysqli_data_seek($result, 0); ?>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <?php if ($row['image'] != "") { ?>
                        <img src="images/<?php echo clean($row['image']); ?>" class="card-img-top" style="height:220px; object-fit:cover;" alt="news image">
                    <?php } ?>
                    <div class="card-body">
                        <h4 class="card-title"><?php echo clean($row['title']); ?></h4>
                        <p class="text-muted"><small><?php echo $row['created_at']; ?></small></p>
                        <p class="card-text"><?php echo clean(substr($row['content'], 0, 120)); ?>...</p>
                        <a href="article.php?id=<?php echo $row['id']; ?>" class="btn btn-dark btn-sm">Read more</a>

                        <?php if (isset($_SESSION['admin'])) { ?>
                            <a href="edit_news.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                            <a href="delete_news.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php bottom(); ?>
