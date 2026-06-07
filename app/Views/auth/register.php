<?= view('layout/header') ?>

<div class="auth-container">
    <h2>Register</h2>

    <!-- PESAN ERROR -->
    <?php if(session()->getFlashdata('error')): ?>
        <div style="color:red; font-size:13px; margin-bottom:10px;">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- PESAN SUKSES -->
    <?php if(session()->getFlashdata('success')): ?>
        <div style="color:green; font-size:13px; margin-bottom:10px;">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <!-- FORM REGISTER -->
    <form method="post" action="/register">

        <input 
            type="text" 
            name="username" 
            placeholder="Username"
            required
        >

        <input 
            type="email" 
            name="email" 
            placeholder="Email"
            required
        >

        <input 
            type="password" 
            name="password" 
            placeholder="Password"
            required
        >

        <input 
            type="password" 
            name="confirm_password" 
            placeholder="Konfirmasi Password"
            required
        >

        <button type="submit">Daftar</button>
    </form>

    <p>
        Sudah punya akun? 
        <a href="/login">Login</a>
    </p>
</div>

<?= view('layout/footer') ?>