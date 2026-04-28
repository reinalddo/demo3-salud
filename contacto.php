<?php
include 'includes/funciones.php';

$contactoConfig = load_json_data('contacto/config.json', []);
$hero = $contactoConfig['hero'] ?? [];
$intro = $contactoConfig['intro'] ?? [];
$contacto = $contactoConfig['contacto'] ?? [];
$mapa = $contactoConfig['mapa'] ?? [];
$beneficios = $contactoConfig['beneficios'] ?? [];

$pageTitle = $contactoConfig['pageTitle'] ?? ('Contacto - ' . $clinic_name);
include 'includes/header.php';
?>

<main>
    <section class="contact-hero">
        <div class="contact-hero-overlay"></div>
        <div class="container position-relative z-1 text-center text-white py-4 py-lg-5">
            <h1 class="contact-hero-title mb-3" data-aos="fade-up"><?php echo htmlspecialchars($hero['titulo'] ?? 'Contacto', ENT_QUOTES, 'UTF-8'); ?></h1>
            <p class="contact-hero-breadcrumb mb-0" data-aos="fade-up" data-aos-delay="100"><?php echo htmlspecialchars($hero['subtitulo'] ?? 'Home / Contacto', ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
        <div class="contact-hero-wave"></div>
        <?php if (!empty($hero['detalleIzquierdo']['url'])): ?>
            <img class="contact-hero-decoration contact-hero-left" src="<?php echo htmlspecialchars(asset_url($hero['detalleIzquierdo']['url']), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($hero['detalleIzquierdo']['alt'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-aos="fade-right">
        <?php endif; ?>
        <?php if (!empty($hero['detalleDerecho']['url'])): ?>
            <img class="contact-hero-decoration contact-hero-right" src="<?php echo htmlspecialchars(asset_url($hero['detalleDerecho']['url']), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($hero['detalleDerecho']['alt'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-aos="fade-left">
        <?php endif; ?>
    </section>

    <section class="section contact-summary bg-white">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-4" data-aos="fade-right">
                    <div class="contact-lead-block">
                        <h2 class="contact-lead-title mb-0"><?php echo htmlspecialchars($intro['titulo'] ?? 'Estamos en contacto siempre.', ENT_QUOTES, 'UTF-8'); ?></h2>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="contact-info-block h-100">
                        <span class="contact-section-label"><?php echo htmlspecialchars($contacto['direccionLabel'] ?? 'Nuestra dirección', ENT_QUOTES, 'UTF-8'); ?></span>
                        <div class="contact-info-list">
                            <div class="contact-info-item">
                                <i class="bi bi-geo-alt"></i>
                                <span><?php echo htmlspecialchars($contacto['direccion'] ?? $clinic_address, ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="contact-info-item">
                                <i class="bi bi-clock"></i>
                                <span><?php echo htmlspecialchars($contacto['horario'] ?? implode(' - ', $clinic_hours), ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="contact-info-block h-100">
                        <span class="contact-section-label"><?php echo htmlspecialchars($contacto['datosLabel'] ?? 'Datos de contacto', ENT_QUOTES, 'UTF-8'); ?></span>
                        <div class="contact-info-list">
                            <?php foreach (($contacto['canales'] ?? []) as $channel): ?>
                                <div class="contact-info-item">
                                    <i class="<?php echo htmlspecialchars($channel['icono'] ?? 'bi bi-info-circle', ENT_QUOTES, 'UTF-8'); ?>"></i>
                                    <div>
                                        <strong><?php echo htmlspecialchars($channel['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></strong>
                                        <a href="<?php echo htmlspecialchars(resolve_link_href($channel['href'] ?? '#'), ENT_QUOTES, 'UTF-8'); ?>" target="<?php echo htmlspecialchars(resolve_link_target($channel['href'] ?? []), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($channel['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?></a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="contact-map-wrap mt-4" data-aos="fade-up">
                <div class="ratio ratio-16x9 contact-map">
                    <iframe src="<?php echo htmlspecialchars($mapa['src'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($mapa['title'] ?? 'Mapa de ubicación', ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-benefits py-4">
        <div class="container">
            <div class="contact-benefits-bar row g-3 text-center">
                <?php foreach ($beneficios as $beneficio): ?>
                    <div class="col-6 col-lg-3" data-aos="fade-up">
                        <div class="contact-benefit-item">
                            <i class="<?php echo htmlspecialchars($beneficio['icono'] ?? 'bi bi-check-circle', ENT_QUOTES, 'UTF-8'); ?>"></i>
                            <strong><?php echo htmlspecialchars($beneficio['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></strong>
                            <span><?php echo htmlspecialchars($beneficio['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
