

<?php $__env->startSection('content'); ?>

<style>
    .hero {
        padding: 60px 20px;
    }
    .hero h1 {
        font-size: 42px;
        margin-bottom: 10px;
    }
    .hero p {
        font-size: 18px;
        color: #555;
        max-width: 700px;
        margin: 0 auto 25px;
    }
    .btn {
        display: inline-block;
        padding: 12px 25px;
        background: #00adb5;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        margin: 5px;
    }
    .btn:hover {
        background: #028a90;
    }
    .section {
        margin-top: 60px;
    }
    .cards {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
        margin-top: 30px;
    }
    .card {
        background: white;
        padding: 20px;
        width: 260px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
</style>

<div class="hero">
    <h1>Hi, I'm Raihan 👋</h1>
    <p>
        Mahasiswa Sistem Informasi yang memiliki minat pada Web Development, UI/UX Design,
        serta pengembangan aplikasi berbasis Laravel dan Database.
    </p>

    <a href="/portfolio" class="btn">Lihat Portfolio</a>
    <a href="/contact" class="btn">Hubungi Saya</a>
</div>

<div class="section">
    <h2>Apa yang Saya Kerjakan?</h2>

    <div class="cards">
        <div class="card">
            <h3>Web Development</h3>
            <p>Membangun website dinamis menggunakan PHP, Laravel, dan MySQL.</p>
        </div>

        <div class="card">
            <h3>UI/UX Design</h3>
            <p>Mendesain tampilan aplikasi yang sederhana, modern, dan mudah digunakan.</p>
        </div>

        <div class="card">
            <h3>System Analysis</h3>
            <p>Menganalisis kebutuhan sistem dan merancang solusi berbasis teknologi.</p>
        </div>
    </div>
</div>

<div class="section">
    <h2>Kenapa Memilih Saya?</h2>
    <p>
        Saya terbiasa mengerjakan project akademik maupun pribadi seperti Sistem Akademik,
        Website List Anime, hingga aplikasi daur ulang kreatif Trash2Craft.
        Saya fokus pada hasil yang rapi, terstruktur, dan mudah dipahami.
    </p>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-app\resources\views/home.blade.php ENDPATH**/ ?>