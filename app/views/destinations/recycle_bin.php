<?php
// Soal 4: Panggil DateHelper
require_once __DIR__ . '/../../helpers/DateHelper.php';
?>

<h2>Recycle Bin (Destinasi Dihapus)</h2>
<a href="index.php?c=destinations&a=index" class="btn btn-secondary" style="margin-bottom: 15px;">&larr; Kembali ke Daftar Destinasi</a>

<!-- Soal 3.A: Tombol Auto-Delete -->
<a href="index.php?c=destinations&a=autoDelete" class="btn btn-warning" 
   style="margin-bottom: 15px; float: right;"
   onclick="return confirm('PERINGATAN! Anda akan menghapus permanen semua data di recycle bin yang lebih lama dari 30 hari. Aksi ini tidak dapat dibatalkan. Lanjutkan?');">
   Hapus Otomatis (Data > 30 Hari)
</a>

<!-- Soal 3.B: Form untuk Bulk Action -->
<form action="index.php?c=destinations&a=bulkAction" method="POST">
    
    <!-- Soal 5: Token CSRF -->
    <?php echo Csrf::input(); ?>

<table>
    <thead>
        <tr>
            <th style="width: 20px;"><input type="checkbox" id="select-all"></th> 
            <th>No.</th>
            <th>Nama Destinasi</th>
            <th>Kategori</th>
            <th>Distrik</th>
            <th>Dihapus Pada</th>
            <th>Aksi (Individual)</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($deletedDestinations)): ?>
            <?php $i = 1; ?>
            <?php foreach ($deletedDestinations as $dest): ?>
                <tr>
                    <td><input type="checkbox" name="ids[]" value="<?php echo $dest['id']; ?>" class="row-checkbox"></td>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo htmlspecialchars($dest['name']); ?></td>
                    <td><?php echo htmlspecialchars($dest['category_name']); ?></td>
                    <td><?php echo htmlspecialchars($dest['district_name']); ?></td>
                    <td>
                        <!-- Soal 4: Menggunakan DateHelper -->
                        <?php echo DateHelper::diffHuman($dest['deleted_at']); ?>
                        <br>
                        <small>(<?php echo DateHelper::format($dest['deleted_at'], 'Y-m-d'); ?>)</small>
                    </td>
                    <td class="action-links">
                        <a href="index.php?c=destinations&a=restore&id=<?php echo $dest['id']; ?>" 
                           class="btn btn-success" 
                           onclick="return confirm('Anda yakin ingin memulihkan destinasi ini?');">Restore</a>
                        
                        <a href="index.php?c=destinations&a=forceDelete&id=<?php echo $dest['id']; ?>" 
                           class="btn btn-danger" 
                           onclick="return confirm('PERINGATAN! Anda akan menghapus data ini secara permanen. Aksi ini tidak dapat dibatalkan. Lanjutkan?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" style="text-align: center;">Recycle bin kosong.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- Soal 3.B: Tombol Bulk Action -->
<?php if (!empty($deletedDestinations)): ?>
<div class="bulk-action-bar">
    <label for="bulk-action" style="margin-right: 10px; font-weight: bold;">Aksi untuk yang dipilih:</label>
    
    <button type="submit" name="action" value="restore" class="btn btn-success" 
            onclick="return confirm('Anda yakin ingin MEMULIHKAN semua item yang dipilih?');">
        Pulihkan Terpilih
    </button>
    
    <button type="submit" name="action" value="delete" class="btn btn-danger" 
            onclick="return confirm('PERINGATAN! Anda yakin ingin MENGHAPUS PERMANEN semua item yang dipilih?');">
        Hapus Permanen Terpilih
    </button>
</div>
<?php endif; ?>

</form>
