<?php
include 'includes/funciones.php';

$serviciosConfig = load_json_data('servicios/config.json', []);
$hero = $serviciosConfig['hero'] ?? [];
$servicios = load_json_collection('servicios/items');

if (empty($servicios)) {
    $servicios = $serviciosConfig['servicios'] ?? [];
}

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
                    <?php
                    $listado = $servicio['listado'] ?? $servicio;
                    $detalle = $servicio['detalle'] ?? [];
                    $slug = trim((string) ($servicio['slug'] ?? ''));
                    if ($slug === '') {
                        $sourceName = pathinfo((string) ($servicio['_source'] ?? ''), PATHINFO_FILENAME);
                        $slug = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $sourceName), '-'));
                    }
                    $serviceUrl = $slug !== '' ? project_url('servicio.php?slug=' . rawurlencode($slug)) : project_url('servicios.php');
                    ?>
                    <div class="col-12 col-sm-6 col-xl-4" data-aos="zoom-in" data-aos-delay="<?php echo (int) (($index + 1) * 80); ?>">
                        <article class="service-card service-card-overlay h-100">
                            <div class="service-card-media">
                                <img src="<?php echo htmlspecialchars(asset_url($listado['imagen'] ?? ($servicio['imagen'] ?? '')), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($listado['alt'] ?? ($listado['titulo'] ?? ($servicio['titulo'] ?? '')), ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="service-card-backdrop"></div>
                                <div class="service-card-copy">
                                    <h3><?php echo htmlspecialchars($listado['titulo'] ?? ($servicio['titulo'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></h3>
                                    <?php if (!empty($listado['resumen'])): ?>
                                        <p class="mb-2 small text-white-50"><?php echo htmlspecialchars($listado['resumen'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    <?php endif; ?>
                                    <a href="<?php echo htmlspecialchars($serviceUrl, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-outline-light btn-sm rounded-2 service-card-link"><?php echo htmlspecialchars($listado['boton'] ?? ($servicio['boton'] ?? 'Más información'), ENT_QUOTES, 'UTF-8'); ?></a>
                                </div>
                                <a href="<?php echo htmlspecialchars($serviceUrl, ENT_QUOTES, 'UTF-8'); ?>" class="stretched-link" aria-label="Ver detalle de <?php echo htmlspecialchars($listado['titulo'] ?? ($servicio['titulo'] ?? 'servicio'), ENT_QUOTES, 'UTF-8'); ?>"></a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
