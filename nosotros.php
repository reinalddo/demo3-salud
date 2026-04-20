<?php
include 'includes/funciones.php';

$nosotrosConfig = load_json_data('nosotros/config.json', []);
$hero = $nosotrosConfig['hero'] ?? [];
$bloques = $nosotrosConfig['bloques'] ?? [];

$pageTitle = $nosotrosConfig['pageTitle'] ?? ('Nosotros - ' . $clinic_name);
include 'includes/header.php';
?>

<main>
    <section class="hero-shell" style="min-height:auto;">
        <div class="container py-5">
            <div class="row align-items-center gy-4">
                <div class="col-lg-6" data-aos="fade-right">
                    <h1 class="hero-title mb-3" style="max-width: 10ch; font-size: clamp(2.4rem, 6vw, 4.2rem);"> <?php echo htmlspecialchars($hero['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h1>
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
                <?php foreach ($bloques as $index => $bloque): ?>
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?php echo (int) (($index + 1) * 90); ?>">
                        <div class="story-card h-100">
                            <i class="<?php echo htmlspecialchars($bloque['icono'] ?? 'bi bi-heart-pulse', ENT_QUOTES, 'UTF-8'); ?>"></i>
                            <h4><?php echo htmlspecialchars($bloque['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h4>
                            <p><?php echo htmlspecialchars($bloque['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
