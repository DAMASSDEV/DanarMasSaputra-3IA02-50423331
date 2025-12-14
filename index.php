<?php
include 'config.php';

// Ambil semua postingan, urutkan dari yang terbaru
$query = "SELECT * FROM posts ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

// Pesan notifikasi
$messages = [
    'added' => '✅ Diary berhasil ditambahkan!',
    'updated' => '✅ Diary berhasil diupdate!',
    'deleted' => '✅ Diary berhasil dihapus!',
    'delete_failed' => '❌ Gagal menghapus diary!',
    'not_found' => '❌ Diary tidak ditemukan!'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blogku - Diary Harianku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📖 Diary Harianku</h1>
            <p class="subtitle">Catatan Keseharian Saya</p>
        </header>

        <nav>
            <a href="index.php" class="active">Beranda</a>
            <a href="service.php">Tulis Diary</a>
        </nav>

        <main>
            <?php if (isset($_GET['msg']) && isset($messages[$_GET['msg']])): ?>
                <div class="alert success">
                    <?php echo $messages[$_GET['msg']]; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error']) && isset($messages[$_GET['error']])): ?>
                <div class="alert error">
                    <?php echo $messages[$_GET['error']]; ?>
                </div>
            <?php endif; ?>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <article class="post">
                        <div class="post-header">
                            <h2><?php echo htmlspecialchars($row['title']); ?></h2>
                            <span class="mood <?php echo $row['mood']; ?>">
                                <?php
                                    $moods = [
                                        'senang' => '😊',
                                        'bahagia' => '😄',
                                        'sedih' => '😢',
                                        'stres' => '😰',
                                        'biasa' => '😐'
                                    ];
                                    echo isset($moods[$row['mood']]) ? $moods[$row['mood']] : '😐';
                                    echo ' ' . ucfirst($row['mood']);
                                ?>
                            </span>
                        </div>
                        <div class="post-meta">
                            <span class="date">📅 <?php echo date('d F Y, H:i', strtotime($row['created_at'])); ?></span>
                        </div>
                        <div class="post-content">
                            <p><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
                        </div>
                        <div class="post-actions">
                            <a href="service.php?action=edit&id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                            <a href="service.php?action=delete&id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus diary ini?')">Hapus</a>
                        </div>
                    </article>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>📝 Belum ada catatan diary. Mulai tulis diary pertamamu!</p>
                    <a href="service.php" class="btn-primary">Tulis Diary Sekarang</a>
                </div>
            <?php endif; ?>
        </main>

        <footer>
            <p>&copy; 2024 Blogku - Diary Pribadi</p>
        </footer>
    </div>
</body>
</html>

<?php mysqli_close($conn); ?>