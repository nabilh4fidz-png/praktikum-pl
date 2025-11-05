<h2>Daftar Destinasi Wisata</h2>

<!-- FORM SEARCH DAN FILTER -->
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

<a href="index.php?c=destinations&a=create" class="btn btn-primary" style="margin-bottom: 15px;">Tambah Destinasi Baru</a>

<table>
    <thead>
        <tr>
            <th>No.</th>
            
            <!-- BARU: HEADER TABEL DENGAN SORTING -->
            <?php
            // Helper function sederhana untuk membuat link header
            function createSortLink($column_name, $display_text, $current_sort_by, $current_order, $base_query_string) {
                $arrow = '';
                $new_order = 'asc'; 
                if ($current_sort_by == $column_name) {
                    if ($current_order == 'asc') {
                        $new_order = 'desc';
                        $arrow = ' ▲'; // Panah ke atas (Ascending)
                    } else {
                        $new_order = 'asc';
                        $arrow = ' ▼'; // Panah ke bawah (Descending)
                    }
                }
                $link = "index.php?c=destinations&a=index" . $base_query_string . "&sort_by=$column_name&order=$new_order";
                return "<th><a href=\"$link\">$display_text$arrow</a></th>";
            }
            
            echo createSortLink('name', 'Nama Destinasi', $sort_by, $order, $header_query_string);
            echo createSortLink('category_name', 'Kategori', $sort_by, $order, $header_query_string);
            echo createSortLink('district_name', 'Distrik', $sort_by, $order, $header_query_string);
            echo createSortLink('address', 'Alamat', $sort_by, $order, $header_query_string);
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
                    <td class="action-links">
                        <a href="index.php?c=destinations&a=show&id=<?php echo $dest['id']; ?>" class="btn btn-secondary">View</a>
                        <a href="index.php?c=destinations&a=edit&id=<?php echo $dest['id']; ?>" class="btn btn-warning">Edit</a>
                        <a href="index.php?c=destinations&a=delete&id=<?php echo $dest['id']; ?>" 
                           class="btn btn-danger" 
                           onclick="return confirm('Anda yakin ingin memindahkan ke recycle bin?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" style="text-align: center;"> <!-- Colspan 7 -->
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

<!-- PAGINATION -->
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
