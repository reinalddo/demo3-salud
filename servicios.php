<?php
include 'includes/funciones.php';

$serviciosConfig = load_json_data('servicios/config.json', []);
$hero = $serviciosConfig['hero'] ?? [];
$servicios = $serviciosConfig['servicios'] ?? [];

$pageTitle = $serviciosConfig['pageTitle'] ?? ('Servicios - ' . $clinic_name);
include 'includes/header.php';
?>

<main>
    <section class="services-hero">
        <div class="services-hero-overlay"></div>
        <?php if (!empty($hero['detalleIzquierdo']['url'])): ?>
            <img class="services-hero-decoration services-hero-left" src="<?php echo htmlspecialchars(asset_url($hero['detalleIzquierdo']['url']), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($hero['detalleIzquierdo']['alt'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-aos="fade-right">
        <?php endif; ?>
        <?php if (!empty($hero['detalleDerecho']['url'])): ?>
            <img class="services-hero-decoration services-hero-right" src="<?php echo htmlspecialchars(asset_url($hero['detalleDerecho']['url']), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($hero['detalleDerecho']['alt'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-aos="fade-left">
        <?php endif; ?>
        <div class="container position-relative z-1 text-center text-white py-4 py-lg-5">
            <div class="services-hero-content" data-aos="fade-up">
                <h1 class="services-hero-title mb-2"><?php echo htmlspecialchars($hero['titulo'] ?? 'Servicios', ENT_QUOTES, 'UTF-8'); ?></h1>
                <p class="services-hero-breadcrumb mb-0"><?php echo htmlspecialchars($hero['subtitulo'] ?? 'Inicio / Servicios', ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        </div>
    </section>

    <section class="section bg-white">
        <div class="container">
            <div class="row g-4 services-grid">
                <?php foreach ($servicios as $index => $servicio): ?>
                    <div class="col-12 col-md-6" data-aos="zoom-in" data-aos-delay="<?php echo (int) (($index + 1) * 80); ?>">
                        <article class="service-card service-card-overlay h-100">
                            <div class="service-card-media">
                                <img src="<?php echo htmlspecialchars(asset_url($servicio['imagen'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($servicio['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="service-card-backdrop"></div>
                                <div class="service-card-copy">
                                    <h3><?php echo htmlspecialchars($servicio['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h3>
                                    <a href="<?php echo htmlspecialchars(project_url('contacto'), ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-outline-light btn-sm rounded-2 service-card-link"><?php echo htmlspecialchars($servicio['boton'] ?? 'Más información', ENT_QUOTES, 'UTF-8'); ?></a>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
