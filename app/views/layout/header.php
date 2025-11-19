<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Destinasi Wisata</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <nav style="display: flex; justify-content: space-between; align-items: center;">
                <ul>
                    <li><a href="index.php?c=destinations&a=index">Daftar Destinasi</a></li>
                    
                    <!-- BARU: Menu khusus Admin -->
                    <?php if (Auth::hasRole('admin') || Auth::hasRole('manager')): ?>
                        <li><a href="index.php?c=destinations&a=create">Tambah Destinasi</a></li>
                    <?php endif; ?>
                    <?php if (Auth::hasRole('admin')): ?>
                        <li><a href="index.php?c=destinations&a=recycleBin" style="background-color: #ffc107; color: #333;">Recycle Bin</a></li>
                        <li><a href="web_manage_users.php">Manage Users</a></li>
                        <li><a href="web_pending_destinations.php">Pending Destinations</a></li>
                    <?php endif; ?>
                </ul>
                
                <!-- BARU: Info User dan Tombol Logout -->
                <div style="color: white; font-size: 0.9em;">
                    Halo, <b><?php echo htmlspecialchars(Auth::user()->name); ?></b> 
                    (Role: <?php echo htmlspecialchars(Auth::role()); ?>)
                    <?php
                    // show notifications (dropdown) if Notification model exists
                    // NOTE: header.php is at app/views/layout, so models live at app/models
                    $notif_path = __DIR__ . '/../../models/Notification.php';
                    if (file_exists($notif_path)) {
                        require_once $notif_path;
                        try {
                            $notif = new Notification();
                            $unread = $notif->countUnread(Auth::id());
                            // small dropdown inline
                            echo '<span id="notif-wrapper" style="position:relative; display:inline-block; margin-left:10px;">';
                            echo '<a href="web_notifications.php" style="color:#fff; text-decoration:underline;">Notifications' . ($unread ? ' (' . $unread . ')' : '') . '</a>';

                            // also show last 5 notifications in a simple dropdown for quick glance
                            $recent = $notif->getByUser(Auth::id());
                            if (!empty($recent)) {
                                echo '<div style="position:absolute; right:0; top:22px; background:#fff; color:#000; border:1px solid #ccc; min-width:300px; display:none; z-index:1000;" class="notif-dropdown">';
                                echo '<ul style="list-style:none;margin:0;padding:8px;max-height:300px;overflow:auto;">';
                                $count = 0;
                                foreach ($recent as $r) {
                                    $count++;
                                    $style = $r['is_read'] ? '' : 'background:#eef;padding:6px;margin-bottom:6px;';
                                    $msg = htmlspecialchars($r['message']);
                                    $time = htmlspecialchars($r['created_at']);
                                    $data = $r['data'] ? json_decode($r['data'], true) : null;
                                    $href = 'web_notifications.php?mark=' . urlencode($r['id']);
                                    if (!empty($data['destination_id'])) {
                                        $href .= '&goto=' . urlencode($data['destination_id']);
                                    }
                                    if (!empty($data['review_id'])) {
                                        $href .= '&review=' . urlencode($data['review_id']);
                                    }
                                    echo "<li style='$style'><a href='" . $href . "' style='color:inherit;text-decoration:none;display:block;'><div style='font-size:0.95em;'>$msg</div><div style='font-size:0.8em;color:#666;'>$time</div></a></li>";
                                    if ($count >= 5) break;
                                }
                                echo '</ul>';
                                echo '<div style="padding:6px;border-top:1px solid #ddd;text-align:center;background:#f9f9f9;"><a href="web_notifications.php">Lihat semua notifikasi</a></div>';
                                echo '</div>';
                            }
                            echo '</span>';
                            // simple JS to toggle dropdown on hover/click
                            echo "<script>document.addEventListener('DOMContentLoaded',function(){var parent=document.getElementById('notif-wrapper'); if(!parent) return; var el=parent.querySelector('.notif-dropdown'); if(el){ parent.addEventListener('mouseover',function(){el.style.display='block'}); parent.addEventListener('mouseout',function(){el.style.display='none'}); }});</script>";
                        } catch (Exception $e) {
                            // ignore
                        }
                    }
                    ?>
                    <a href="index.php?c=auth&a=logout" style="color: #ffc107; margin-left: 15px; text-decoration: underline;">Logout</a>
                </div>
            </nav>
        </header>
        <main>
            <?php
            // Tampilkan flash message jika ada
            if (isset($_SESSION['flash_message'])) {
                echo '<div class="alert alert-success">' . $_SESSION['flash_message'] . '</div>';
                unset($_SESSION['flash_message']);
            }
            ?>