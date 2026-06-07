<?= view('layout/header') ?>

<div class="container">

    <!-- MAP -->
    <div id="map"></div>

    <!-- SIDEBAR -->
    <div class="sidebar">

        <?php if (!isset($reports) || empty($reports)): ?>
            <p style="font-size:13px; color:#777;">
                Belum ada laporan jalan rusak.
            </p>
        <?php else: ?>

            <?php foreach($reports as $r): ?>
                <div 
                    class="card" 
                    onclick="focusMap(<?= $r['latitude'] ?>, <?= $r['longitude'] ?>, this)"
                >

                    <!-- uploader -->
                    <small><?= esc($r['username'] ?? 'Unknown') ?></small>

                    <!-- alamat singkat -->
                    <h4>
                        <?= esc(substr($r['address'] ?? '-', 0, 40)) ?>...
                    </h4>

                    <!-- DETAIL (expand) -->
                    <div class="detail">
                        <p><?= esc($r['address'] ?? '-') ?></p>

                        <!-- tombol hapus -->
                        <?php if(
                            session()->get('user_id') == ($r['user_id'] ?? null) 
                            || session()->get('role') === 'admin'
                        ): ?>
                            <a 
                                href="/report/delete/<?= $r['id'] ?>" 
                                onclick="return confirm('Hapus laporan ini?')"
                            >
                                Hapus
                            </a>
                        <?php endif; ?>
                    </div>

                </div>
            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</div>

<!-- BUTTON TAMBAH -->
<button class="add-btn" onclick="addReport()">+</button>

<!-- KIRIM DATA KE JS (untuk marker) -->
<script>
    // Data ini hanya ada di halaman utama (index)
    const reportsData = <?= json_encode($reports ?? []) ?>;

    // KODE BARU: Membungkus fungsi agar menunggu map.js di footer selesai dimuat
    document.addEventListener("DOMContentLoaded", function () {
        onMapReady(function () {
            renderMarkers(reportsData);
        });
    });
</script>

<?= view('layout/footer') ?>