<?php
require_once 'database.php';
$db = new Database();
$id = $_GET['id'];
$data = $db->getById($id);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama   = $_POST['nama'];
    $merek  = $_POST['merek'];
    $harga  = $_POST['harga'];
    $stok   = $_POST['stok'];
    $status = $_POST['status'];

    if ($db->updateActionFigure($id, $nama, $merek, $harga, $stok, $status)) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Gagal mengupdate data.";
    }
}

require_once 'layout/web_header.php';
?>

<div class="container py-5">
    <div class="row">

        <div class="col-md-4 d-flex flex-column justify-content-center px-5">
            <h2 class="fw-bold text-white mb-2">Edit <br>Action Figure</h2>
            <p class="text-secondary">Perbarui informasi action figure yang sudah ada.</p>
            <a href="index.php" class="btn btn-outline-secondary rounded-pill mt-3 w-50">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="col-md-8">
            <div class="p-4 rounded-4" style="background:#1a1a1a; border: 1px solid #2a2a2a;">

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger rounded-3"><?= $error ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Nama Action Figure</label>
                        <input type="text" class="form-control bg-dark text-white border-secondary rounded-3"
                            name="nama" value="<?= htmlspecialchars($data['nama'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Merek</label>
                        <input type="text" class="form-control bg-dark text-white border-secondary rounded-3"
                            name="merek" value="<?= htmlspecialchars($data['merek'] ?? '') ?>" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label text-secondary small">Harga (IDR)</label>
                            <input type="number" class="form-control bg-dark text-white border-secondary rounded-3"
                                name="harga" value="<?= $data['harga'] ?? '' ?>" min="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-secondary small">Stok</label>
                            <input type="number" class="form-control bg-dark text-white border-secondary rounded-3"
                                name="stok" value="<?= $data['stok'] ?? '' ?>" min="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-secondary small">Status</label>
                            <select class="form-select bg-dark text-white border-secondary rounded-3" name="status" required>
                                <option value="regular" <?= ($data['status'] ?? '') == 'regular' ? 'selected' : '' ?>>Regular</option>
                                <option value="limited" <?= ($data['status'] ?? '') == 'limited' ? 'selected' : '' ?>>Limited Edition</option>
                                <option value="exclusive" <?= ($data['status'] ?? '') == 'exclusive' ? 'selected' : '' ?>>Exclusive</option>
                            </select>
                        </div>
                    </div>

                    <button class="btn btn-warning rounded-pill px-4 mt-2 text-dark fw-bold" type="submit">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                    </button>
                </form>

            </div>
        </div>

    </div>
</div>

<?php require_once 'layout/web_footer.php'; ?>