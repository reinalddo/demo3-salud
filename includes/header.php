<?php
include_once __DIR__ . '/funciones.php';

$themeConfig = load_json_data('theme/config.json', []);
$themeColors = $themeConfig['colores'] ?? [];
$themeEffects = $themeConfig['efectos'] ?? [];
$headerConfig = load_json_data('header/config.json', []);

$headerLogo = $headerConfig['logo'] ?? [];
$headerMenu = $headerConfig['menu'] ?? [];
$headerSocial = $headerConfig['social'] ?? [];
$headerCta = $headerConfig['botonCita'] ?? [];

$headerLogoImage = $headerLogo['imagen'] ?? [];
$headerLogoText = $headerLogo['texto'] ?? $clinic_name;
$headerLogoSubtitle = $headerLogo['subtexto'] ?? $clinic_tagline;
$headerLogoHref = $headerLogo['href'] ?? './';
$headerLogoTarget = $headerLogo['target'] ?? '_self';
$headerLogoTitle = $headerLogo['title'] ?? 'Ir al inicio';
$headerLogoIcon = $headerLogo['icono'] ?? 'bi bi-heart-pulse-fill';
$headerCtaText = $headerCta['texto'] ?? 'Cita';
$headerCtaHref = $headerCta['href'] ?? wa_link('Hola, quiero agendar una cita.');
$headerCtaResolvedHref = resolve_link_href($headerCta['href'] ?? $headerCtaHref);
$headerCtaResolvedTarget = resolve_link_target($headerCta['href'] ?? [], $headerCta['target'] ?? '_blank');
$headerCtaTitle = $headerCta['title'] ?? 'Agendar cita por WhatsApp';

$themePrimary = htmlspecialchars($themeColors['primary'] ?? '#2f97dc', ENT_QUOTES, 'UTF-8');
$themeAccent = htmlspecialchars($themeColors['accent'] ?? '#8fd3ff', ENT_QUOTES, 'UTF-8');
$themeSurface = htmlspecialchars($themeColors['surface'] ?? '#ffffff', ENT_QUOTES, 'UTF-8');
$themeSoft = htmlspecialchars($themeColors['soft'] ?? '#f1f8fe', ENT_QUOTES, 'UTF-8');
$themeDark = htmlspecialchars($themeColors['dark'] ?? '#0f4c75', ENT_QUOTES, 'UTF-8');
$themeText = htmlspecialchars($themeColors['text'] ?? '#0b2b40', ENT_QUOTES, 'UTF-8');
$themeNavbarText = htmlspecialchars($themeColors['navbarText'] ?? '#ffffff', ENT_QUOTES, 'UTF-8');
$themeNavbarHover = htmlspecialchars($themeColors['navbarHover'] ?? '#dff2ff', ENT_QUOTES, 'UTF-8');
$themeNavbarScrolled = htmlspecialchars($themeColors['navbarScrolled'] ?? '#2f97dc', ENT_QUOTES, 'UTF-8');
$themeFooterBg = htmlspecialchars($themeColors['footerBg'] ?? '#2f97dc', ENT_QUOTES, 'UTF-8');
$themeFooterText = htmlspecialchars($themeColors['footerText'] ?? '#ffffff', ENT_QUOTES, 'UTF-8');
$themeHeroOverlay = htmlspecialchars($themeColors['heroOverlay'] ?? 'linear-gradient(135deg, rgba(28,129,202,0.96), rgba(78,184,242,0.88))', ENT_QUOTES, 'UTF-8');
$themeNavbarShadow = htmlspecialchars($themeEffects['navbarShadow'] ?? '0 10px 25px rgba(8, 48, 78, 0.18)', ENT_QUOTES, 'UTF-8');
$themeCardShadow = htmlspecialchars($themeEffects['cardShadow'] ?? '0 20px 40px rgba(8, 48, 78, 0.12)', ENT_QUOTES, 'UTF-8');
$themeTextShadow = htmlspecialchars($themeEffects['textShadow'] ?? '0 8px 24px rgba(0,0,0,0.18)', ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') : htmlspecialchars($clinic_name, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($clinic_tagline, ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="icon" href="<?php echo htmlspecialchars(asset_url($clinic_favicon), ENT_QUOTES, 'UTF-8'); ?>" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="<?php echo htmlspecialchars(asset_url('css/estilos.css'), ENT_QUOTES, 'UTF-8'); ?>" rel="stylesheet">
    <style>
        :root {
            --primary: <?php echo $themePrimary; ?>;
            --accent: <?php echo $themeAccent; ?>;
            --surface: <?php echo $themeSurface; ?>;
            --soft: <?php echo $themeSoft; ?>;
            --dark: <?php echo $themeDark; ?>;
            --text: <?php echo $themeText; ?>;
            --navbar-text: <?php echo $themeNavbarText; ?>;
            --navbar-hover: <?php echo $themeNavbarHover; ?>;
            --navbar-scrolled: <?php echo $themeNavbarScrolled; ?>;
            --footer-bg: <?php echo $themeFooterBg; ?>;
            --footer-text: <?php echo $themeFooterText; ?>;
            --hero-overlay: <?php echo $themeHeroOverlay; ?>;
            --navbar-shadow: <?php echo $themeNavbarShadow; ?>;
            --card-shadow: <?php echo $themeCardShadow; ?>;
            --text-shadow-soft: <?php echo $themeTextShadow; ?>;
        }
    </style>
</head>
<body>
<nav id="mainNavbar" class="navbar navbar-expand-lg navbar-dark fixed-top site-navbar">
    <div class="container">
        <a class="navbar-brand" href="<?php echo htmlspecialchars(project_url($headerLogoHref), ENT_QUOTES, 'UTF-8'); ?>" target="<?php echo htmlspecialchars($headerLogoTarget, ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($headerLogoTitle, ENT_QUOTES, 'UTF-8'); ?>">
            <?php if (!empty($headerLogoImage['url'])): ?>
                <span class="brand-mark">
                    <img src="<?php echo htmlspecialchars(asset_url($headerLogoImage['url']), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($headerLogoImage['alt'] ?? $headerLogoText, ENT_QUOTES, 'UTF-8'); ?>">
                </span>
            <?php else: ?>
                <span class="brand-mark brand-icon"><i class="<?php echo htmlspecialchars($headerLogoIcon, ENT_QUOTES, 'UTF-8'); ?>"></i></span>
            <?php endif; ?>
            <span class="brand-copy">
                <strong><?php echo htmlspecialchars($headerLogoText, ENT_QUOTES, 'UTF-8'); ?></strong>
                <small><?php echo htmlspecialchars($headerLogoSubtitle, ENT_QUOTES, 'UTF-8'); ?></small>
            </span>
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <?php foreach ($headerMenu as $item): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo htmlspecialchars(project_url($item['href'] ?? './'), ENT_QUOTES, 'UTF-8'); ?>" target="<?php echo htmlspecialchars($item['target'] ?? '_self', ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($item['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="navbar-social d-flex align-items-center gap-2 ms-lg-3 mt-3 mt-lg-0">
                <?php foreach ($headerSocial as $social): ?>
                    <a class="social-link" href="<?php echo htmlspecialchars(project_url($social['href'] ?? '#'), ENT_QUOTES, 'UTF-8'); ?>" target="<?php echo htmlspecialchars($social['target'] ?? '_self', ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($social['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?php echo htmlspecialchars($social['red'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"><i class="bi bi-<?php echo htmlspecialchars($social['red'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"></i></a>
                <?php endforeach; ?>
                <a class="btn btn-light btn-cta rounded-pill px-4 fw-bold" href="<?php echo htmlspecialchars($headerCtaResolvedHref, ENT_QUOTES, 'UTF-8'); ?>" target="<?php echo htmlspecialchars($headerCtaResolvedTarget, ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($headerCtaTitle, ENT_QUOTES, 'UTF-8'); ?>"><i class="bi bi-whatsapp me-1"></i><?php echo htmlspecialchars($headerCtaText, ENT_QUOTES, 'UTF-8'); ?></a>
            </div>
        </div>
    </div>
</nav>
