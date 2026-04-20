<?php
include 'includes/funciones.php';

$nosotrosConfig = load_json_data('nosotros/config.json', []);
$hero = $nosotrosConfig['hero'] ?? [];
$introduccion = $nosotrosConfig['introduccion'] ?? [];
$estadistica = $nosotrosConfig['estadistica'] ?? [];
$staff = $nosotrosConfig['staff'] ?? [];
$ventajas = $nosotrosConfig['ventajas'] ?? [];

$pageTitle = $nosotrosConfig['pageTitle'] ?? ('Nosotros - ' . $clinic_name);
include 'includes/header.php';
?>

<main>
    <section class="about-hero">
        <div class="about-hero-overlay"></div>
        <?php if (!empty($hero['detalleIzquierdo']['url'])): ?>
            <img class="about-hero-decoration about-hero-left" src="<?php echo htmlspecialchars(asset_url($hero['detalleIzquierdo']['url']), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($hero['detalleIzquierdo']['alt'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-aos="fade-right">
        <?php endif; ?>
        <?php if (!empty($hero['detalleDerecho']['url'])): ?>
            <img class="about-hero-decoration about-hero-right" src="<?php echo htmlspecialchars(asset_url($hero['detalleDerecho']['url']), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($hero['detalleDerecho']['alt'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-aos="fade-left">
        <?php endif; ?>
        <div class="container position-relative z-1 text-center text-white py-4 py-lg-5">
            <div class="about-hero-content" data-aos="fade-up">
                <h1 class="about-hero-title mb-2"><?php echo htmlspecialchars($hero['titulo'] ?? 'Nosotros', ENT_QUOTES, 'UTF-8'); ?></h1>
                <p class="about-hero-breadcrumb mb-0"><?php echo htmlspecialchars($hero['subtitulo'] ?? 'Inicio / Nosotros', ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        </div>
    </section>

    <section class="section about-intro bg-white">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-5" data-aos="fade-right">
                    <img class="img-fluid rounded-4 shadow-lg about-intro-image" src="<?php echo htmlspecialchars(asset_url($introduccion['imagen'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($introduccion['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    <h2 class="about-section-title mb-3"><?php echo htmlspecialchars($introduccion['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h2>
                    <?php foreach (($introduccion['texto'] ?? []) as $paragraph): ?>
                        <p class="about-intro-text"><?php echo htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endforeach; ?>
                    <ul class="about-checklist list-unstyled mb-0 mt-4">
                        <?php foreach (($introduccion['lista'] ?? []) as $item): ?>
                            <li><i class="bi bi-check-circle-fill"></i><span><?php echo htmlspecialchars($item, ENT_QUOTES, 'UTF-8'); ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="about-stats section">
        <div class="container">
            <div class="about-stats-panel" data-aos="zoom-in">
                <div class="row align-items-center gy-4">
                    <div class="col-md-4 text-center">
                        <div class="about-stats-value"><?php echo htmlspecialchars($estadistica['valor'] ?? '80%', ENT_QUOTES, 'UTF-8'); ?></div>
                        <small class="about-stats-caption">Clientes totalmente satisfechos</small>
                    </div>
                    <div class="col-md-8">
                        <h2 class="about-stats-title"><?php echo htmlspecialchars($estadistica['titulo'] ?? 'Nuestros pacientes nos avalan', ENT_QUOTES, 'UTF-8'); ?></h2>
                        <p class="about-stats-text mb-0"><?php echo htmlspecialchars($estadistica['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section about-staff bg-white">
        <div class="container">
            <div class="row align-items-start gy-4 mb-4">
                <div class="col-lg-4" data-aos="fade-up">
                    <h2 class="about-section-title mb-0 text-lg-start text-center"><?php echo htmlspecialchars($staff['titulo'] ?? 'STAFF MÉDICO', ENT_QUOTES, 'UTF-8'); ?></h2>
                </div>
                <div class="col-lg-8" data-aos="fade-up" data-aos-delay="100">
                    <p class="about-staff-text mb-0"><?php echo htmlspecialchars($staff['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
            </div>

            <div class="row g-4">
                <?php foreach (($staff['items'] ?? []) as $index => $member): ?>
                    <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?php echo (int) (($index + 1) * 80); ?>">
                        <article class="staff-card h-100">
                            <div class="staff-card-image">
                                <img src="<?php echo htmlspecialchars(asset_url($member['imagen'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($member['nombre'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                            </div>
                            <div class="staff-card-body">
                                <h4><?php echo htmlspecialchars($member['nombre'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h4>
                                <p><?php echo htmlspecialchars($member['cargo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                                <a href="<?php echo htmlspecialchars(project_url('contacto'), ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-sm btn-primary rounded-pill fw-bold w-100"><?php echo htmlspecialchars($member['boton'] ?? 'Más información', ENT_QUOTES, 'UTF-8'); ?></a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="about-advantages py-4">
        <div class="container">
            <div class="about-advantages-bar row g-3 text-center">
                <?php foreach ($ventajas as $item): ?>
                    <div class="col-6 col-lg-3" data-aos="fade-up">
                        <div class="about-advantage-item">
                            <i class="<?php echo htmlspecialchars($item['icono'] ?? 'bi bi-check-circle', ENT_QUOTES, 'UTF-8'); ?>"></i>
                            <strong><?php echo htmlspecialchars($item['titulo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></strong>
                            <span><?php echo htmlspecialchars($item['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
