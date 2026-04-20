<?php
include 'includes/funciones.php';

$contactoConfig = load_json_data('contacto/config.json', []);
$hero = $contactoConfig['hero'] ?? [];
$canales = $contactoConfig['canales'] ?? [];
$mapa = $contactoConfig['mapa'] ?? [];
$formulario = $contactoConfig['formulario'] ?? [];

$pageTitle = $contactoConfig['pageTitle'] ?? ('Contacto - ' . $clinic_name);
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
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5" data-aos="fade-up">
                    <div class="story-card h-100">
                        <h4 class="mb-4"><?php echo htmlspecialchars($formulario['titulo'] ?? 'Canales de contacto', ENT_QUOTES, 'UTF-8'); ?></h4>
                        <?php foreach ($canales as $canal): ?>
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width:2.6rem;height:2.6rem;background:rgba(47,151,220,.1);color:var(--primary);"><i class="<?php echo htmlspecialchars($canal['icono'] ?? 'bi bi-info-circle', ENT_QUOTES, 'UTF-8'); ?>"></i></div>
                                <div>
                                    <strong class="d-block"><?php echo htmlspecialchars($canal['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></strong>
                                    <a href="<?php echo htmlspecialchars(resolve_link_href($canal['href'] ?? '#'), ENT_QUOTES, 'UTF-8'); ?>" target="<?php echo htmlspecialchars(resolve_link_target($canal['href'] ?? []), ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($canal['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($canal['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?></a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="story-card h-100">
                        <h4 class="mb-4">Ubicacion</h4>
                        <div class="ratio ratio-4x3 rounded-4 overflow-hidden">
                            <iframe src="<?php echo htmlspecialchars($mapa['src'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($mapa['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="story-card h-100">
                        <h4 class="mb-3"><?php echo htmlspecialchars($formulario['titulo'] ?? 'Mensaje rapido', ENT_QUOTES, 'UTF-8'); ?></h4>
                        <p class="mb-4">Escribenos por WhatsApp para coordinar tu valoracion.</p>
                        <a class="btn btn-primary rounded-pill w-100 fw-bold" href="<?php echo htmlspecialchars(wa_link('Hola, deseo mas informacion sobre terapia celular.'), ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">
                            <i class="bi bi-whatsapp me-1"></i><?php echo htmlspecialchars($formulario['boton'] ?? 'Enviar por WhatsApp', ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
