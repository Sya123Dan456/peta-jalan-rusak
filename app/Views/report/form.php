<?= view('layout/header') ?>

<div style="padding:20px;">

    <h2 style="margin-bottom:15px;">Tambah Laporan Jalan Rusak</h2>

    <!-- PESAN ERROR -->
    <?php if(session()->getFlashdata('error')): ?>
        <div style="color:red; font-size:13px; margin-bottom:10px;">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- MAP PILIH LOKASI -->
    <div id="map" style="height:300px; margin-bottom:15px;"></div>

    <!-- FORM -->
    <form method="post" action="/report/add">

        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">

        <input 
            type="text" 
            name="title" 
            placeholder="Judul (opsional)"
            style="width:100%; padding:10px; margin-bottom:10px;"
        >

        <input 
            type="text" 
            name="address" 
            placeholder="Alamat lengkap"
            required
            style="width:100%; padding:10px; margin-bottom:10px;"
        >

        <textarea 
            name="description" 
            placeholder="Deskripsi kondisi jalan"
            style="width:100%; padding:10px; margin-bottom:10px;"
        ></textarea>

        <button type="submit">Simpan Laporan</button>
    </form>

</div>

<!-- SCRIPT PILIH KOORDINAT -->
<script>
    let marker;

    document.addEventListener("DOMContentLoaded", function () {

        // inisialisasi map
        let map = L.map('map').setView([-6.2, 106.8], 13);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: 'OSM'
        }).addTo(map);

        // klik map → ambil koordinat
        map.on('click', function (e) {

            let lat = e.latlng.lat;
            let lng = e.latlng.lng;

            // isi ke input hidden
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;

            // hapus marker lama
            if (marker) {
                map.removeLayer(marker);
            }

            // tambah marker baru
            marker = L.marker([lat, lng]).addTo(map);
        });

    });
</script>

<?= view('layout/footer') ?>