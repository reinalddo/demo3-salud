<?php
$footerConfig = load_json_data('footer/config.json', []);

$footerBrand = $footerConfig['marca'] ?? [];
$footerLinks = $footerConfig['enlaces'] ?? [];
$footerSocial = $footerConfig['social'] ?? [];
$footerContact = $footerConfig['contacto'] ?? [];
$footerHours = $footerConfig['horario'] ?? $clinic_hours;
$footerCopyright = $footerConfig['copyright'] ?? 'Todos los derechos reservados.';

$footerBrandName = $footerBrand['nombre'] ?? $clinic_name;
$footerBrandSubtitle = $footerBrand['subtitulo'] ?? $clinic_tagline;
$footerBrandHref = $footerBrand['href'] ?? './';
$footerAddress = $footerContact['direccion'] ?? $clinic_address;
$footerPhone = $footerContact['telefono'] ?? [
    'texto' => $clinic_phone_display,
    'href' => $clinic_tel_href,
    'title' => 'Llamar al consultorio',
    'target' => '_self',
];
$footerEmail = $footerContact['correo'] ?? [
    'texto' => $clinic_email_display,
    'href' => $clinic_email_href,
    'title' => 'Enviar correo',
    'target' => '_self',
];
?>

<footer class="site-footer">
    <div class="container">
        <div class="row justify-content-center text-center gy-4">
            <div class="col-lg-8">
                <a class="footer-brand" href="<?php echo htmlspecialchars(project_url($footerBrandHref), ENT_QUOTES, 'UTF-8'); ?>">
                    <span class="footer-brand-mark"><i class="bi bi-heart-pulse-fill"></i></span>
                    <span>
                        <strong><?php echo htmlspecialchars($footerBrandName, ENT_QUOTES, 'UTF-8'); ?></strong>
                        <small><?php echo htmlspecialchars($footerBrandSubtitle, ENT_QUOTES, 'UTF-8'); ?></small>
                    </span>
                </a>
                <p class="footer-lead mt-3 mb-0"><?php echo htmlspecialchars($footerAddress, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="footer-contact d-flex flex-column flex-md-row justify-content-center gap-3 mt-3">
                    <a href="<?php echo htmlspecialchars($footerPhone['href'] ?? '#', ENT_QUOTES, 'UTF-8'); ?>" target="<?php echo htmlspecialchars($footerPhone['target'] ?? '_self', ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($footerPhone['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"><i class="bi bi-telephone me-1"></i><?php echo htmlspecialchars($footerPhone['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?></a>
                    <a href="<?php echo htmlspecialchars($footerEmail['href'] ?? '#', ENT_QUOTES, 'UTF-8'); ?>" target="<?php echo htmlspecialchars($footerEmail['target'] ?? '_self', ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($footerEmail['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"><i class="bi bi-envelope me-1"></i><?php echo htmlspecialchars($footerEmail['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?></a>
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-3 text-md-start">
                <h6 class="footer-title">Enlaces</h6>
                <ul class="footer-links list-unstyled mb-0">
                    <?php foreach ($footerLinks as $link): ?>
                        <li><a href="<?php echo htmlspecialchars(project_url($link['href'] ?? './'), ENT_QUOTES, 'UTF-8'); ?>" target="<?php echo htmlspecialchars($link['target'] ?? '_self', ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($link['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($link['texto'] ?? '', ENT_QUOTES, 'UTF-8'); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="col-12 col-md-4 col-lg-3 text-md-start">
                <h6 class="footer-title">Horario</h6>
                <ul class="footer-hours list-unstyled mb-0">
                    <?php foreach ((array) $footerHours as $item): ?>
                        <li><?php echo htmlspecialchars($item, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="col-12 col-md-4 col-lg-3 text-md-start">
                <h6 class="footer-title">Redes</h6>
                <div class="footer-social d-flex gap-2 flex-wrap">
                    <?php foreach ($footerSocial as $social): ?>
                        <a href="<?php echo htmlspecialchars(project_url($social['href'] ?? '#'), ENT_QUOTES, 'UTF-8'); ?>" target="<?php echo htmlspecialchars($social['target'] ?? '_self', ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($social['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?php echo htmlspecialchars($social['red'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"><i class="bi bi-<?php echo htmlspecialchars($social['red'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"></i></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="footer-bottom text-center mt-5 pt-3">
            <small>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($footerBrandName, ENT_QUOTES, 'UTF-8'); ?>. <?php echo htmlspecialchars($footerCopyright, ENT_QUOTES, 'UTF-8'); ?></small>
        </div>
    </div>
</footer>

<a class="floating-whatsapp" href="<?php echo htmlspecialchars(wa_link('Hola, quiero agendar una cita.'), ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>
<button class="scroll-top" type="button" aria-label="Subir">
    <i class="bi bi-arrow-up-short"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="<?php echo htmlspecialchars(asset_url('js/main.js'), ENT_QUOTES, 'UTF-8'); ?>"></script>
</body>
</html>
