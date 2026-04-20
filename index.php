<?php
include 'includes/funciones.php';

$inicioConfig = load_json_data('inicio/config.json', []);
$heroSlides = $inicioConfig['hero']['slides'] ?? [];
$bienvenida = $inicioConfig['bienvenida'] ?? [];
$terapia = $inicioConfig['terapia'] ?? [];
$noticias = $inicioConfig['noticias'] ?? [];

$pageTitle = $inicioConfig['pageTitle'] ?? ('Inicio - ' . $clinic_name);
include 'includes/header.php';
?>

<main class="overflow-hidden">
    <section class="hero-shell">
        <div id="homeHero" class="carousel slide carousel-fade hero-carousel" data-bs-ride="carousel" data-bs-interval="6500" data-bs-touch="true">
            <div class="carousel-inner">
                <?php foreach ($heroSlides as $index => $slide): ?>
                    <div class="carousel-item<?php echo $index === 0 ? ' active' : ''; ?>">
                        <div class="hero-slide">
                            <div class="container">
                                <div class="row align-items-center gy-4">
                                    <div class="col-lg-6" data-aos="fade-right">
                                        <span class="hero-kicker"><?php echo htmlspecialchars($slide['badge'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                                        <h1 class="hero-title"><?php echo nl2br(htmlspecialchars($slide['titulo'] ?? '', ENT_QUOTES, 'UTF-8')); ?></h1>
                                        <p class="hero-text"><?php echo htmlspecialchars($slide['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                                        <div class="hero-actions">
                                            <a class="btn btn-light" href="<?php echo htmlspecialchars(resolve_link_href($slide['botonPrimario'] ?? []), ENT_QUOTES, 'UTF-8'); ?>" target="<?php echo htmlspecialchars(resolve_link_target($slide['botonPrimario'] ?? []), ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($slide['botonPrimario']['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                <i class="bi bi-plus-circle me-1"></i><?php echo htmlspecialchars($slide['botonPrimario']['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                            </a>
                                            <a class="btn btn-outline-light" href="<?php echo htmlspecialchars(resolve_link_href($slide['botonSecundario'] ?? []), ENT_QUOTES, 'UTF-8'); ?>" target="<?php echo htmlspecialchars(resolve_link_target($slide['botonSecundario'] ?? []), ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($slide['botonSecundario']['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                <i class="bi bi-whatsapp me-1"></i><?php echo htmlspecialchars($slide['botonSecundario']['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-6" data-aos="fade-left" data-aos-delay="150">
                                        <div class="hero-image-wrap">
                                            <div class="hero-image-glow"></div>
                                            <img class="hero-image img-fluid" src="<?php echo htmlspecialchars(asset_url($slide['imagen']['url'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($slide['imagen']['alt'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if (count($heroSlides) > 1): ?>
                <button class="carousel-control-prev" type="button" data-bs-target="#homeHero" data-bs-slide="prev" aria-label="Anterior">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#homeHero" data-bs-slide="next" aria-label="Siguiente">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            <?php endif; ?>
        </div>
        <div class="hero-wave">
            <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z"></path>
            </svg>
        </div>
    </section>

    <section class="section bg-white">
        <div class="container">
            <div class="welcome-grid">
                <div class="welcome-copy" data-aos="fade-up">
                    <h2 class="section-title display-6 mb-3"><?php echo htmlspecialchars($bienvenida['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h2>
                    <?php foreach (($bienvenida['parrafos'] ?? []) as $paragraph): ?>
                        <p><?php echo htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endforeach; ?>
                </div>
                <div class="welcome-mosaic" data-aos="fade-left" data-aos-delay="120">
                    <?php foreach (($bienvenida['imagenes'] ?? []) as $item): ?>
                        <div class="mosaic-card<?php echo !empty($item['quote']) ? ' mosaic-quote' : ''; ?>">
                            <?php if (!empty($item['quote'])): ?>
                                <div class="quote-card-inner">
                                    <?php if (!empty($item['imagen']['url'])): ?>
                                        <div class="quote-avatar">
                                            <img src="<?php echo htmlspecialchars(asset_url($item['imagen']['url']), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($item['imagen']['alt'] ?? $item['autor'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                        </div>
                                    <?php endif; ?>
                                    <p>"<?php echo htmlspecialchars($item['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"</p>
                                    <small><?php echo htmlspecialchars($item['autor'] ?? '', ENT_QUOTES, 'UTF-8'); ?></small>
                                </div>
                            <?php else: ?>
                                <img src="<?php echo htmlspecialchars(asset_url($item['url'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($item['alt'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-soft story-section">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="story-visual">
                        <div class="story-ring"></div>
                        <div class="story-ring small"></div>
                        <div class="story-image-main" style="background-image: url('<?php echo htmlspecialchars(asset_url($terapia['imagen']['url'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>');">
                            <img src="<?php echo htmlspecialchars(asset_url($terapia['imagen']['url'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($terapia['imagen']['alt'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <?php if (!empty($terapia['imagenSecundaria']['url'])): ?>
                            <div class="story-image-storyboard">
                                <img src="<?php echo htmlspecialchars(asset_url($terapia['imagenSecundaria']['url']), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($terapia['imagenSecundaria']['alt'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    <h2 class="section-title mb-4"><?php echo htmlspecialchars($terapia['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h2>
                    <div class="story-cards">
                        <?php foreach (($terapia['items'] ?? []) as $index => $item): ?>
                            <article class="story-card" data-aos="zoom-in" data-aos-delay="<?php echo (int) (($index + 1) * 80); ?>">
                                <i class="<?php echo htmlspecialchars($item['icono'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"></i>
                                <h4><?php echo htmlspecialchars($item['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h4>
                                <p><?php echo htmlspecialchars($item['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-white">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div data-aos="fade-up">
                    <h2 class="section-title mb-2"><?php echo htmlspecialchars($noticias['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h2>
                    <p class="section-lead mb-0"><?php echo htmlspecialchars($noticias['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
                <?php if (!empty($noticias['boton']['href'])): ?>
                    <a class="btn btn-outline-primary rounded-pill px-4 fw-bold" data-aos="fade-left" href="<?php echo htmlspecialchars(resolve_link_href($noticias['boton'] ?? []), ENT_QUOTES, 'UTF-8'); ?>" target="<?php echo htmlspecialchars(resolve_link_target($noticias['boton'] ?? []), ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($noticias['boton']['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($noticias['boton']['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?></a>
                <?php endif; ?>
            </div>
            <div class="news-grid">
                <?php foreach (($noticias['items'] ?? []) as $index => $item): ?>
                    <article class="news-card" data-aos="fade-up" data-aos-delay="<?php echo (int) (($index + 1) * 70); ?>">
                        <div class="thumb">
                            <img src="<?php echo htmlspecialchars(asset_url($item['imagen']['url'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($item['imagen']['alt'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="news-date">
                                <?php echo htmlspecialchars($item['fecha']['dia'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                <span><?php echo htmlspecialchars($item['fecha']['mes'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                        </div>
                        <div class="news-body">
                            <div class="news-tag"><?php echo htmlspecialchars($item['categoria'] ?? 'Noticias', ENT_QUOTES, 'UTF-8'); ?></div>
                            <h4><?php echo htmlspecialchars($item['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h4>
                            <p><?php echo htmlspecialchars($item['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                            <a class="more" href="<?php echo htmlspecialchars(resolve_link_href($item['boton'] ?? []), ENT_QUOTES, 'UTF-8'); ?>" target="<?php echo htmlspecialchars(resolve_link_target($item['boton'] ?? []), ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($item['boton']['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($item['boton']['texto'] ?? 'Más información', ENT_QUOTES, 'UTF-8'); ?></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
