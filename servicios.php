<?php
include 'includes/funciones.php';

$serviciosConfig = load_json_data('servicios/config.json', []);
$hero = $serviciosConfig['hero'] ?? [];
$servicios = $serviciosConfig['servicios'] ?? [];

$pageTitle = $serviciosConfig['pageTitle'] ?? ('Servicios - ' . $clinic_name);
include 'includes/header.php';
?>

<main>
    <section class="hero-shell" style="min-height:auto;">
        <div class="container py-5">
            <div class="row align-items-center gy-4">
                <div class="col-lg-6" data-aos="fade-right">
                    <h1 class="hero-title mb-3" style="max-width: 11ch; font-size: clamp(2.4rem, 6vw, 4.2rem);"> <?php echo htmlspecialchars($hero['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h1>
                    <p class="hero-text"><?php echo htmlspecialchars($hero['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <img class="img-fluid rounded-4 shadow-lg" src="<?php echo htmlspecialchars(asset_url($hero['imagen'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($hero['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>
            </div>
        </div>
        <div class="hero-wave"><svg viewBox="0 0 1200 120" preserveAspectRatio="none"><path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z"></path></svg></div>
    </section>

    <section class="section bg-white">
        <div class="container">
            <div class="row g-4">
                <?php foreach ($servicios as $index => $servicio): ?>
                    <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="<?php echo (int) (($index + 1) * 80); ?>">
                        <article class="news-card h-100">
                            <div class="thumb">
                                <img src="<?php echo htmlspecialchars(asset_url($servicio['imagen'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($servicio['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                            </div>
                            <div class="news-body">
                                <div class="news-tag"><i class="<?php echo htmlspecialchars($servicio['icono'] ?? 'bi bi-heart-pulse', ENT_QUOTES, 'UTF-8'); ?> me-1"></i> Servicio</div>
                                <h4><?php echo htmlspecialchars($servicio['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h4>
                                <p><?php echo htmlspecialchars($servicio['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
