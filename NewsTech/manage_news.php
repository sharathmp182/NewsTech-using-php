<?php
include 'db.php';
admin_only();

$result = mysqli_query($conn, "SELECT * FROM news ORDER BY id DESC");

top("Manage News - NewsTech");
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Manage News</h2>
        <a href="add_news.php" class="btn btn-success">Add News</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td>
                            <?php if ($row['image'] != "") { ?>
                                <img src="images/<?php echo clean($row['image']); ?>" width="80" alt="news">
                            <?php } ?>
                        </td>
                        <td><?php echo clean($row['title']); ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td>
                            <a href="edit_news.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                            <a href="delete_news.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <a href="admin.php" class="btn btn-secondary">Back to Admin Panel</a>
</div>

<?php bottom(); ?>
