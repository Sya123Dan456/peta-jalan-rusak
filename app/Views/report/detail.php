<?= view('layout/header') ?>

<div style="padding:20px; max-width:800px; margin:auto;">

    <h2 style="margin-bottom:10px;">
        <?= esc($report['title'] ?? 'Detail Laporan') ?>
    </h2>

    <small style="color:#777;">
        Dilaporkan oleh: <?= esc($report['username']) ?>
    </small>

    <hr style="margin:15px 0;">

    <!-- MAP -->
    <div id="map" style="height:300px; margin-bottom:15px;"></div>

    <!-- INFORMASI -->
    <div style="background:white; padding:15px; border-radius:10px; border:1px solid #eee;">

        <p><strong>Alamat:</strong></p>
        <p style="margin-bottom:10px;">
            <?= esc($report['address']) ?>
        </p>

        <p><strong>Deskripsi:</strong></p>
        <p style="margin-bottom:10px;">
            <?= esc($report['description'] ?? '-') ?>
        </p>

        <p style="font-size:12px; color:#777;">
            Dibuat pada: <?= $report['created_at'] ?>
        </p>

        <!-- AKSI -->
        <div style="margin-top:15px;">

            <?php if (
                session()->get('user_id') == $report['user_id']
                || session()->get('role') === 'admin'
            ): ?>
                <a
                    href="/report/delete/<?= $report['id'] ?>"
                    style="color:red;"
                    onclick="return confirm('Hapus laporan ini?')">
                    Hapus
                </a>
            <?php endif; ?>

            <a href="/" style="margin-left:10px;">Kembali</a>
        </div>

    </div>

</div>

<!-- SCRIPT MAP -->
<script>
    document.addEventListener("DOMContentLoaded", function() {

        let lat = <?= json_encode($report['latitude']) ?>;
        let lng = <?= json_encode($report['longitude']) ?>;


        let map = L.map('map').setView([lat, lng], 18);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: 'OSM'
        }).addTo(map);

        L.marker([lat, lng])
            .addTo(map)
            .bindPopup("Lokasi jalan rusak")
            .openPopup();

    });
</script>

<?= view('layout/footer') ?>