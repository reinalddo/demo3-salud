<?php
include 'includes/funciones.php';

$servicios = load_json_collection('servicios/items');
$slug = trim((string) ($_GET['slug'] ?? ''));
$servicio = null;

foreach ($servicios as $item) {
    $itemSlug = trim((string) ($item['slug'] ?? ''));
    if ($itemSlug === '') {
        $itemSource = pathinfo((string) ($item['_source'] ?? ''), PATHINFO_FILENAME);
        $itemSlug = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $itemSource), '-'));
    }

    if ($itemSlug === $slug) {
        $servicio = $item;
        break;
    }
}

if (!$servicio) {
    http_response_code(404);
}

$listado = $servicio['listado'] ?? [];
$detalle = $servicio['detalle'] ?? [];
$hero = $detalle['hero'] ?? [];
$intro = $detalle['intro'] ?? [];
$bloques = $detalle['bloques'] ?? [];
$cta = $detalle['cta'] ?? [];

$pageTitle = $detalle['pageTitle'] ?? (($listado['titulo'] ?? 'Servicio') . ' - ' . $clinic_name);
include 'includes/header.php';
?>

<main>
    <section class="service-detail-hero">
        <div class="service-detail-overlay"></div>
        <?php if (!empty($hero['detalleIzquierdo']['url'])): ?>
            <img class="service-detail-decoration service-detail-left" src="<?php echo htmlspecialchars(asset_url($hero['detalleIzquierdo']['url']), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($hero['detalleIzquierdo']['alt'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-aos="fade-right">
        <?php endif; ?>
        <?php if (!empty($hero['detalleDerecho']['url'])): ?>
            <img class="service-detail-decoration service-detail-right" src="<?php echo htmlspecialchars(asset_url($hero['detalleDerecho']['url']), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($hero['detalleDerecho']['alt'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-aos="fade-left">
        <?php endif; ?>
        <div class="container position-relative z-1 text-center text-white py-4 py-lg-5">
            <div class="service-detail-hero-content" data-aos="fade-up">
                <h1 class="service-detail-title mb-2"><?php echo htmlspecialchars($hero['titulo'] ?? ($listado['titulo'] ?? 'Servicio'), ENT_QUOTES, 'UTF-8'); ?></h1>
                <p class="service-detail-breadcrumb mb-0"><?php echo htmlspecialchars($hero['subtitulo'] ?? 'Inicio / Servicios', ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        </div>
    </section>

    <?php if (!$servicio): ?>
        <section class="section bg-white">
            <div class="container">
                <div class="alert alert-warning mb-0">No se encontró el servicio solicitado.</div>
            </div>
        </section>
    <?php else: ?>
        <section class="section bg-white">
            <div class="container">
                <div class="row align-items-center gy-4">
                    <?php if (!empty($intro['imagen'])): ?>
                        <div class="col-lg-5" data-aos="fade-right">
                            <img class="img-fluid rounded-4 shadow-lg service-detail-image" src="<?php echo htmlspecialchars(asset_url($intro['imagen']), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($intro['titulo'] ?? $listado['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    <?php endif; ?>
                    <div class="<?php echo !empty($intro['imagen']) ? 'col-lg-7' : 'col-12'; ?>" data-aos="fade-left">
                        <h2 class="service-detail-section-title mb-3"><?php echo htmlspecialchars($intro['titulo'] ?? $listado['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h2>
                        <?php foreach (($intro['texto'] ?? []) as $paragraph): ?>
                            <p class="service-detail-text"><?php echo htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php endforeach; ?>

                        <?php if (!empty($intro['lista'])): ?>
                            <ul class="service-detail-list list-unstyled mb-0 mt-4">
                                <?php foreach ($intro['lista'] as $item): ?>
                                    <li><i class="bi bi-check-circle-fill"></i><span><?php echo htmlspecialchars($item, ENT_QUOTES, 'UTF-8'); ?></span></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <?php foreach ($bloques as $index => $bloque): ?>
            <section class="section <?php echo $index % 2 === 0 ? 'bg-light' : 'bg-white'; ?>">
                <div class="container">
                    <div class="row align-items-center gy-4 <?php echo !empty($bloque['imagen']) && $index % 2 === 1 ? 'flex-lg-row-reverse' : ''; ?>">
                        <?php if (!empty($bloque['imagen'])): ?>
                            <div class="col-lg-5" data-aos="fade-<?php echo $index % 2 === 0 ? 'right' : 'left'; ?>">
                                <img class="img-fluid rounded-4 shadow-lg service-detail-image" src="<?php echo htmlspecialchars(asset_url($bloque['imagen']), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($bloque['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                            </div>
                        <?php endif; ?>
                        <div class="<?php echo !empty($bloque['imagen']) ? 'col-lg-7' : 'col-12'; ?>" data-aos="fade-<?php echo $index % 2 === 0 ? 'left' : 'right'; ?>">
                            <h3 class="service-detail-block-title mb-3"><?php echo htmlspecialchars($bloque['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h3>
                            <?php foreach (($bloque['texto'] ?? []) as $paragraph): ?>
                                <p class="service-detail-text"><?php echo htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php endforeach; ?>

                            <?php if (!empty($bloque['lista'])): ?>
                                <ul class="service-detail-list list-unstyled mb-0 mt-3">
                                    <?php foreach ($bloque['lista'] as $item): ?>
                                        <li><i class="bi bi-dot"></i><span><?php echo htmlspecialchars($item, ENT_QUOTES, 'UTF-8'); ?></span></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php endforeach; ?>

        <section class="service-detail-cta py-4 py-lg-5">
            <div class="container">
                <div class="service-detail-cta-box text-center" data-aos="zoom-in">
                    <h3 class="mb-2"><?php echo htmlspecialchars($cta['titulo'] ?? 'Agenda tu cita', ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p class="mb-3"><?php echo htmlspecialchars($cta['texto'] ?? 'Cuéntanos tu caso y te orientamos con una valoración personalizada.', ENT_QUOTES, 'UTF-8'); ?></p>
                    <a href="<?php echo htmlspecialchars(resolve_link_href($cta['link'] ?? ['tipo' => 'whatsapp', 'mensaje' => 'Hola, quiero información sobre ' . ($listado['titulo'] ?? 'un servicio')]), ENT_QUOTES, 'UTF-8'); ?>" target="<?php echo htmlspecialchars(resolve_link_target($cta['link'] ?? ['tipo' => 'whatsapp']), ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-primary rounded-pill px-4 fw-bold"><?php echo htmlspecialchars($cta['boton'] ?? 'Solicitar cita', ENT_QUOTES, 'UTF-8'); ?></a>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>