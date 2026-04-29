<?php
require_once 'database.php';
$db = new Database();

if (isset($_POST['delete_id'])) {
    $db->deleteActionFigure($_POST['delete_id']);
    header("Location: index.php");
    exit();
}

$dataActionFigure = $db->getAll();
require_once 'layout/web_header.php';
?>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-white mb-0">Vault Figure</h3>
            <p class="text-secondary small mb-0">Kelola koleksi action figure kamu</p>
        </div>
        <a href="tambah.php" class="btn btn-primary rounded-pill px-4">
            <i class="bi bi-plus-lg me-1"></i> Tambah
        </a>
    </div>

    <?php if (empty($dataActionFigure)): ?>
        <div class="text-center py-5 text-secondary">
            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
            <p>Belum ada data action figure</p>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($dataActionFigure as $index => $item): ?>
                <div class="col-md-4">
                    <div class="p-3 rounded-4 h-100" style="background:#1a1a1a; border:1px solid #2a2a2a;">
                        
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex justify-content-center align-items-center" style="width:45px; height:45px;">
                                <i class="bi bi-box-fill fs-5"></i>
                            </div>
                            <?php if ($item['status'] == 'limited'): ?>
                                <span class="badge bg-danger bg-opacity-25 text-danger rounded-pill px-3">Limited</span>
                            <?php elseif ($item['status'] == 'exclusive'): ?>
                                <span class="badge bg-warning bg-opacity-25 text-warning rounded-pill px-3">Exclusive</span>
                            <?php else: ?>
                                <span class="badge bg-info bg-opacity-25 text-info rounded-pill px-3">Regular</span>
                            <?php endif; ?>
                        </div>

                        <h5 class="fw-bold text-white mb-1"><?= htmlspecialchars($item['nama']) ?></h5>
                        <p class="text-secondary small mb-3"><?= htmlspecialchars($item['merek']) ?></p>

                        <div class="d-flex justify-content-between mb-3">
                            <div>
                                <p class="text-secondary small mb-0">Harga</p>
                                <p class="text-white fw-semibold mb-0">Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                            </div>
                            <div class="text-end">
                                <p class="text-secondary small mb-0">Stok</p>
                                <p class="text-white fw-semibold mb-0"><?= $item['stok'] ?> pcs</p>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="edit.php?id=<?= $item['id'] ?>" class="btn btn-outline-light btn-sm rounded-pill w-50">
                                <i class="bi bi-pencil me-1"></i> Edit
                            </a>
                            <form method="POST" action="" class="w-50">
                                <input type="hidden" name="delete_id" value="<?= $item['id'] ?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill w-100"
                                    onclick="return confirm('Yakin mau hapus?')">
                                    <i class="bi bi-trash3 me-1"></i> Hapus
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<?php require_once 'layout/web_footer.php'; ?>