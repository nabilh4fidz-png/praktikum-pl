<?php
// Soal 1: Ambil error & input lama
$errors = $_SESSION['validation_errors'] ?? [];
$old = $_SESSION['old_input'] ?? $destination; 
unset($_SESSION['validation_errors']);
unset($_SESSION['old_input']);
?>

<h2><?php echo $page_title; ?></h2>

<form action="<?php echo $form_action; ?>" method="POST">

    <!-- Soal 5: Token CSRF -->
    <?php echo Csrf::input(); ?>

    <!-- Soal 1: Box Error Validator -->
    <?php
    if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <strong>Validasi Gagal!</strong>
            <ul style="margin-top: 10px; margin-bottom: 0;">
                <?php foreach ($errors as $fieldErrors): ?>
                    <?php foreach ($fieldErrors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif;
    ?>

    <div class="form-group">
        <label for="name">Nama Destinasi</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($old['name'] ?? ''); ?>" required>
    </div>

    <div class="form-group">
        <label for="address">Alamat</label>
        <textarea id="address" name="address" required><?php echo htmlspecialchars($old['address'] ?? ''); ?></textarea>
    </div>

    <div class="form-group">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" required><?php echo htmlspecialchars($old['description'] ?? ''); ?></textarea>
    </div>

    <div class="form-group">
        <label for="category_id">Kategori</label>
        <select id="category_id" name="category_id" required>
            <option value="">-- Pilih Kategori --</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo $category['id']; ?>" <?php echo (isset($old['category_id']) && $old['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($category['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="district_id">Distrik</label>
        <select id="district_id" name="district_id" required>
            <option value="">-- Pilih Distrik --</option>
            <?php foreach ($districts as $district): ?>
                <option value="<?php echo $district['id']; ?>" <?php echo (isset($old['district_id']) && $old['district_id'] == $district['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($district['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <?php // Jika controller mengirim daftar $managers (hanya untuk admin), tampilkan dropdown assign manager ?>
    <?php if (!empty($managers)): ?>
        <div class="form-group">
            <label for="manager_user_id">Manager (assign)</label>
            <select id="manager_user_id" name="manager_user_id">
                <option value="">-- Tidak ada --</option>
                <?php foreach ($managers as $m): ?>
                    <option value="<?php echo $m['id']; ?>" <?php echo (isset($old['manager_user_id']) && $old['manager_user_id'] == $m['id']) || (isset($destination['manager_user_id']) && $destination['manager_user_id'] == $m['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($m['name'] . ' <' . $m['email'] . '>'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <small>Hanya Admin yang bisa assign atau mengganti manager destinasi.</small>
        </div>
    <?php endif; ?>

    <div class="form-group">
        <label>Fasilitas</label>
        <div class="checkbox-group">
            <?php 
            $selected_facilities = $old['facilities'] ?? ($destination['facilities'] ?? []);
            foreach ($facilities as $facility): 
            ?>
                <label>
                    <input type="checkbox" name="facilities[]" value="<?php echo $facility['id']; ?>" <?php echo in_array($facility['id'], $selected_facilities) ? 'checked' : ''; ?>>
                    <?php echo htmlspecialchars($facility['name']); ?>
                </label>
            <?php endforeach; ?>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="index.php?c=destinations&a=index" class="btn btn-secondary">Batal</a>

</form>
