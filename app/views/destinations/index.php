<h2>Daftar Destinasi Wisata</h2>

<!-- Form Search dan Filter -->
<div class="filter-form">
    <form action="index.php" method="GET">
        <input type="hidden" name="c" value="destinations">
        <input type="hidden" name="a" value="index">
        <input type="text" name="search" placeholder="Cari nama destinasi..." value="<?php echo htmlspecialchars($search ?? ''); ?>">
        <select name="filter_category">
            <option value="">-- Semua Kategori --</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo $category['id']; ?>" 
                    <?php echo (isset($filter_category) && $filter_category == $category['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($category['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary">Cari</button>
        <a href="index.php?c=destinations&a=index" class="btn btn-secondary">Reset</a>
    </form>
</div>

<!-- BARU: Tampilkan tombol "Tambah" untuk Admin dan Manager -->
<?php if (Auth::hasRole('admin') || Auth::hasRole('manager')): ?>
    <a href="index.php?c=destinations&a=create" class="btn btn-primary" style="margin-bottom: 15px;">Tambah Destinasi Baru</a>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <?php
            // Helper function untuk sorting header
            function createSortLink($column_name, $display_text, $current_sort_by, $current_order, $base_query_string) {
                $arrow = '';
                $new_order = 'asc'; 
                if ($current_sort_by == $column_name) {
                    if ($current_order == 'asc') {
                        $new_order = 'desc';
                        $arrow = ' ▲';
                    } else {
                        $new_order = 'asc';
                        $arrow = ' ▼';
                    }
                }
                $link = "index.php?c=destinations&a=index" . $base_query_string . "&sort_by=$column_name&order=$new_order";
                return "<th><a href=\"$link\">$display_text$arrow</a></th>";
            }
            echo createSortLink('name', 'Nama Destinasi', $sort_by, $order, $header_query_string);
            echo createSortLink('category_name', 'Kategori', $sort_by, $order, $header_query_string);
            echo createSortLink('district_name', 'Distrik', $sort_by, $order, $header_query_string);
            echo createSortLink('address', 'Alamat', $sort_by, $order, $header_query_string);
            echo "<th>Manager</th>";
            ?>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($destinations)): ?>
            <?php $start_number = (($current_page - 1) * $limit) + 1; ?>
            <?php foreach ($destinations as $index => $dest): ?>
                <tr>
                    <td><?php echo $start_number + $index; ?></td>
                    <td><?php echo htmlspecialchars($dest['name']); ?></td>
                    <td><?php echo htmlspecialchars($dest['category_name']); ?></td>
                    <td><?php echo htmlspecialchars($dest['district_name']); ?></td>
                    <td><?php echo htmlspecialchars($dest['address']); ?></td>
                    <td><?php echo htmlspecialchars($dest['manager_name'] ?? '-'); ?></td>
                    
                    <!-- BARU: Tampilkan tombol aksi berdasarkan Role -->
                    <td class="action-links">
                        <a href="index.php?c=destinations&a=show&id=<?php echo $dest['id']; ?>" class="btn btn-secondary">View</a>
                        
                        <?php // Tampilkan "Edit". Admin selalu bisa; Manager lihat tombol tapi hanya dapat klik jika pemilik ?>
                        <?php if (Auth::hasRole('admin')): ?>
                            <a href="index.php?c=destinations&a=edit&id=<?php echo $dest['id']; ?>" class="btn btn-warning">Edit</a>
                        <?php elseif (Auth::hasRole('manager')): ?>
                            <?php if (isset($dest['manager_user_id']) && $dest['manager_user_id'] == Auth::id()): ?>
                                <a href="index.php?c=destinations&a=edit&id=<?php echo $dest['id']; ?>" class="btn btn-warning">Edit</a>
                            <?php else: ?>
                                <a href="#" class="btn btn-warning disabled" title="Anda bukan pemilik destinasi ini" onclick="return false;" style="opacity:0.6; pointer-events:none;">Edit</a>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php // Tampilkan "Delete" jika Admin ?>
                        <?php if (Auth::hasRole('admin')): ?>
                            <a href="index.php?c=destinations&a=delete&id=<?php echo $dest['id']; ?>" 
                               class="btn btn-danger" 
                               onclick="return confirm('Anda yakin ingin memindahkan ke recycle bin?');">Delete</a>
                        <?php endif; ?>

                        <?php // Tampilkan Approve jika Admin dan destinasi belum terverifikasi ?>
                        <?php if (Auth::hasRole('admin') && isset($dest['is_verified']) && $dest['is_verified'] == 0): ?>
                            <a href="index.php?c=destinations&a=approve&id=<?php echo $dest['id']; ?>" 
                               class="btn btn-success" 
                               onclick="return confirm('Setujui destinasi ini untuk tampil publik?');">Approve</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" style="text-align: center;">
                    <?php if (!empty($search) || !empty($filter_category)): ?>
                        Data tidak ditemukan.
                    <?php else: ?>
                        Belum ada data destinasi.
                    <?php endif; ?>
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- Pagination (Sudah membawa parameter sorting) -->
<div class="pagination">
    <?php if (isset($total_pages) && $total_pages > 1): ?>
        <?php if ($current_page > 1): ?>
            <a href="index.php?c=destinations&a=index&page=<?php echo $current_page - 1; ?><?php echo $pagination_query_string; ?>">&laquo; Prev</a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="index.php?c=destinations&a=index&page=<?php echo $i; ?><?php echo $pagination_query_string; ?>" 
               class="<?php echo ($i == $current_page) ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>
        <?php if ($current_page < $total_pages): ?>
            <a href="index.php?c=destinations&a=index&page=<?php echo $current_page + 1; ?><?php echo $pagination_query_string; ?>">Next &raquo;</a>
        <?php endif; ?>
    <?php endif; ?>
</div>