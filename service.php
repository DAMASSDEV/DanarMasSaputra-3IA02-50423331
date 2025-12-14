<?php
include 'config.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// PROSES HAPUS
if ($action == 'delete' && $id > 0) {
    $query = "DELETE FROM posts WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php?msg=deleted");
    } else {
        header("Location: index.php?error=delete_failed");
    }
    exit;
}

// PROSES TAMBAH/UPDATE
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $mood = mysqli_real_escape_string($conn, $_POST['mood']);
    $post_id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if (!empty($title) && !empty($content)) {
        if ($post_id > 0) {
            // UPDATE
            $query = "UPDATE posts SET title='$title', content='$content', mood='$mood' WHERE id=$post_id";
            $redirect = "index.php?msg=updated";
        } else {
            // INSERT
            $query = "INSERT INTO posts (title, content, mood) VALUES ('$title', '$content', '$mood')";
            $redirect = "index.php?msg=added";
        }

        if (mysqli_query($conn, $query)) {
            header("Location: $redirect");
            exit;
        } else {
            header("Location: form.php?error=" . urlencode(mysqli_error($conn)));
            exit;
        }
    } else {
        header("Location: form.php?error=empty_fields");
        exit;
    }
}

// AMBIL DATA UNTUK EDIT
if ($action == 'edit' && $id > 0) {
    $query = "SELECT * FROM posts WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $post = mysqli_fetch_assoc($result);

    if (!$post) {
        header("Location: index.php?error=not_found");
        exit;
    }
} else {
    $post = null;
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $post ? 'Edit' : 'Tulis'; ?> Diary - Blogku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📖 Diary Harianku</h1>
            <p class="subtitle"><?php echo $post ? 'Edit Catatan' : 'Tulis Catatan Baru'; ?></p>
        </header>

        <nav>
            <a href="index.php">Beranda</a>
            <a href="service.php" class="active">Tulis Diary</a>
        </nav>

        <main>
            <?php if (isset($_GET['error'])): ?>
                <div class="alert error">
                    ❌
                    <?php
                        if ($_GET['error'] == 'empty_fields') echo 'Judul dan isi diary harus diisi!';
                        else echo 'Terjadi kesalahan: ' . htmlspecialchars($_GET['error']);
                    ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="service.php" class="form-diary">
                <?php if ($post): ?>
                    <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="title">Judul Diary</label>
                    <input type="text" id="title" name="title"
                           value="<?php echo $post ? htmlspecialchars($post['title']) : ''; ?>"
                           placeholder="Masukkan judul diary..." required>
                </div>

                <div class="form-group">
                    <label for="mood">Mood Hari Ini</label>
                    <select id="mood" name="mood" required>
                        <option value="senang" <?php echo ($post && $post['mood'] == 'senang') ? 'selected' : ''; ?>>😊 Senang</option>
                        <option value="bahagia" <?php echo ($post && $post['mood'] == 'bahagia') ? 'selected' : ''; ?>>😄 Bahagia</option>
                        <option value="biasa" <?php echo ($post && $post['mood'] == 'biasa') ? 'selected' : ''; ?>>😐 Biasa Saja</option>
                        <option value="sedih" <?php echo ($post && $post['mood'] == 'sedih') ? 'selected' : ''; ?>>😢 Sedih</option>
                        <option value="stres" <?php echo ($post && $post['mood'] == 'stres') ? 'selected' : ''; ?>>😰 Stres</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="content">Isi Diary</label>
                    <textarea id="content" name="content" rows="10"
                              placeholder="Ceritakan harimu..." required><?php echo $post ? htmlspecialchars($post['content']) : ''; ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        💾 <?php echo $post ? 'Update' : 'Simpan'; ?> Diary
                    </button>
                    <a href="index.php" class="btn-secondary">Batal</a>
                </div>
            </form>
        </main>

        <footer>
            <p>&copy; 2024 Blogku - Diary Pribadi</p>
        </footer>
    </div>
</body>
</html>