<?php
include 'db.php';
admin_only();

// Count news and users for the dashboard
$news_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM news"));
$user_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users"));

top("Admin Panel - NewsTech");
?>

<div class="container">
    <h2 class="mb-4">Admin Panel</h2>

    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h1><?php echo $news_count; ?></h1>
                    <p class="mb-0">Total news</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h1><?php echo $user_count; ?></h1>
                    <p class="mb-0">Registered users</p>
                </div>
            </div>
        </div>
    </div>

    <a href="add_news.php" class="btn btn-success">Add News</a>
    <a href="manage_news.php" class="btn btn-primary">Manage News</a>
    <a href="index.php" class="btn btn-secondary">View Website</a>
</div>

<?php bottom(); ?>
