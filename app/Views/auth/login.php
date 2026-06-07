<?= view('layout/header') ?>

<div class="auth-container">
    <h2>Login</h2>

    <!-- PESAN ERROR -->
    <?php if(session()->getFlashdata('error')): ?>
        <div style="color:red; font-size:13px; margin-bottom:10px;">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- FORM LOGIN -->
    <form method="post" action="/login">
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

        <button type="submit">Login</button>
    </form>

    <p>
        Belum punya akun? 
        <a href="/register">Daftar</a>
    </p>
</div>

<?= view('layout/footer') ?>