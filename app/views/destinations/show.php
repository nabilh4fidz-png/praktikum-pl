<?php
require_once __DIR__ . '/../../helpers/DateHelper.php';
?>

<h2><?php echo htmlspecialchars($destination['name']); ?></h2>
<a href="index.php?c=destinations&a=index" class="btn btn-secondary" style="margin-bottom: 15px;">&larr; Kembali ke Daftar</a>

<?php // Tampilkan tombol Edit di halaman detail juga: Admin selalu, Manager hanya jika pemilik ?>
<?php if (Auth::hasRole('admin')): ?>
    <a href="index.php?c=destinations&a=edit&id=<?php echo $destination['id']; ?>" class="btn btn-warning" style="margin-left:10px;">Edit</a>
<?php elseif (Auth::hasRole('manager')): ?>
    <?php if (isset($destination['manager_user_id']) && $destination['manager_user_id'] == Auth::id()): ?>
        <a href="index.php?c=destinations&a=edit&id=<?php echo $destination['id']; ?>" class="btn btn-warning" style="margin-left:10px;">Edit</a>
    <?php else: ?>
        <a href="#" class="btn btn-warning disabled" title="Anda bukan pemilik destinasi ini" onclick="return false;" style="margin-left:10px; opacity:0.6; pointer-events:none;">Edit</a>
    <?php endif; ?>
<?php endif; ?>

<p><strong>Kategori:</strong> <?php echo htmlspecialchars($destination['category_name']); ?></p>
<p><strong>Distrik:</strong> <?php echo htmlspecialchars($destination['district_name']); ?></p>
<?php if (!empty($destination['manager_name'])): ?>
    <p><strong>Manager:</strong> <?php echo htmlspecialchars($destination['manager_name'] . ' <' . ($destination['manager_email'] ?? '') . '>'); ?></p>
<?php endif; ?>
<p><strong>Alamat:</strong> <?php echo nl2br(htmlspecialchars($destination['address'])); ?></p>
<p><strong>Deskripsi:</strong></p>
<div style="padding: 10px; background: #f9f9f9; border-radius: 4px;">
    <?php echo nl2br(htmlspecialchars($destination['description'])); ?>
</div>

<h3 style="margin-top: 20px;">Fasilitas</h3>
<ul>
    <?php
    if (class_exists('Facility')) {
        $facilityModel = new Facility();
        $allFacilities = $facilityModel->getAll();
        $facilityMap = [];
        foreach ($allFacilities as $fac) { $facilityMap[$fac['id']] = $fac['name']; }
    } else { $facilityMap = []; }

    if (!empty($destination['facilities'])):
        foreach ($destination['facilities'] as $facility_id):
            if(isset($facilityMap[$facility_id])):
    ?>
            <li><?php echo htmlspecialchars($facilityMap[$facility_id]); ?></li>
    <?php 
            endif;
        endforeach;
    else:
    ?>
        <li>Tidak ada data fasilitas.</li>
    <?php endif; ?>
</ul>

<hr>

<h3>Reviews</h3>
<div class="reviews-list">
    <?php if (!empty($reviews)): ?>
        <?php foreach ($reviews as $review): ?>
            <div class="review-item" style="border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 10px;">
                <strong><?php echo htmlspecialchars($review['display_user_name']); ?></strong> 
                (Rating: <?php echo $review['rating']; ?>/5)
                
                <!-- BARU: Tombol Hapus Review (hanya Admin atau Pemilik) -->
                <?php if (Auth::hasRole('admin') || (isset($review['user_id']) && Auth::id() == $review['user_id'])): ?>
                    <a href="index.php?c=reviews&a=delete&id=<?php echo $review['id']; ?>" 
                       onclick="return confirm('Anda yakin ingin menghapus review ini?');"
                       style="color: red; font-size: 0.8em; margin-left: 10px;">[Hapus]</a>
                <?php endif; ?>
                
                <p style="margin: 5px 0 0 0;"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                <small style="color: #888;">
                    Pada: <?php echo DateHelper::diffHuman($review['created_at']); ?>
                </small>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Belum ada review untuk destinasi ini.</p>
    <?php endif; ?>
</div>

<!-- BARU: Cek apakah sudah login untuk menampilkan form -->
<?php if (Auth::check()): ?>

    <h4 style="margin-top: 20px;">Tambahkan Review Anda</h4>
    <?php
    $reviewErrors = $_SESSION['review_errors'] ?? [];
    unset($_SESSION['review_errors']);

    if (!empty($reviewErrors)): ?>
        <div class="alert alert-danger">
            <strong>Validasi Gagal!</strong>
            <ul style="margin-top: 10px; margin-bottom: 0;">
                <?php foreach ($reviewErrors as $fieldErrors): ?>
                    <?php foreach ($fieldErrors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="index.php?c=reviews&a=store" method="POST">
        <?php echo Csrf::input(); ?>
        <input type="hidden" name="destination_id" value="<?php echo $destination['id']; ?>">
        
        <!-- Field "Nama Anda" DIHAPUS, karena nama diambil dari sesi login -->

        <div class="form-group">
            <label for="rating">Rating (1-5)</label>
            <select id="rating" name="rating" required>
                <option value="5">5 - Sangat Bagus</option>
                <option value="4">4 - Bagus</option>
                <option value="3">3 - Cukup</option>
                <option value="2">2 - Kurang</option>
                <option value="1">1 - Buruk</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="comment">Komentar</label>
            <textarea id="comment" name="comment" required></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary">Kirim Review</button>

    </form>

<?php else: ?>
    <!-- Jika belum login -->
    <div style="padding: 15px; background-color: #f9f9f9; border: 1px solid #eee; border-radius: 8px; text-align: center; margin-top: 20px;">
        <a href="index.php?c=auth&a=login"><b>Login</b></a> untuk menambahkan review Anda.
    </div>
<?php endif; ?>