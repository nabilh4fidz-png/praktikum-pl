<?php
// Soal 4: Panggil DateHelper
require_once __DIR__ . '/../../helpers/DateHelper.php';
?>

<h2><?php echo htmlspecialchars($destination['name']); ?></h2>
<a href="index.php?c=destinations&a=index" class="btn btn-secondary" style="margin-bottom: 15px;">&larr; Kembali ke Daftar</a>

<p><strong>Kategori:</strong> <?php echo htmlspecialchars($destination['category_name']); ?></p>
<p><strong>Distrik:</strong> <?php echo htmlspecialchars($destination['district_name']); ?></p>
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
        foreach ($allFacilities as $fac) {
            $facilityMap[$fac['id']] = $fac['name'];
        }
    } else {
        $facilityMap = []; 
    }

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
                
                <!-- Soal 2: Menampilkan nama dari 'users' atau 'user_name' -->
                <strong><?php echo htmlspecialchars($review['display_user_name'] ?? $review['user_name']); ?></strong> 
                
                (Rating: <?php echo $review['rating']; ?>/5)
                <p style="margin: 5px 0 0 0;"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                
                <!-- Soal 4: Menggunakan DateHelper -->
                <small style="color: #888;">
                    Pada: <?php echo DateHelper::diffHuman($review['created_at']); ?>
                </small>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Belum ada review untuk destinasi ini.</p>
    <?php endif; ?>
</div>

<!-- Form Tambah Review -->
<h4 style="margin-top: 20px;">Tambahkan Review Anda</h4>

<?php
// Soal 1: Menampilkan error validasi untuk review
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
<?php endif;
?>

<form action="index.php?c=reviews&a=store" method="POST">
    
    <!-- Soal 5: Token CSRF -->
    <?php echo Csrf::input(); ?>
    
    <input type="hidden" name="destination_id" value="<?php echo $destination['id']; ?>">
    
    <div class="form-group">
        <label for="user_name">Nama Anda</label>
        <input type="text" id="user_name" name="user_name" required>
    </div>
    
    <div class="form-group">
        <label for="rating">Rating (1-5)</label>
        <!-- Ganti dari select ke input text untuk tes validator -->
        <input type="text" id="rating" name="rating" required>
    </div>
    
    <div class="form-group">
        <label for="comment">Komentar</label>
        <textarea id="comment" name="comment" required></textarea>
    </div>
    
    <button type="submit" class="btn btn-primary">Kirim Review</button>

</form>
