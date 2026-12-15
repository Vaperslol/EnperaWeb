<?php
$pageTitle = 'Főoldal - N/A';
$pageDescription = 'N/A hivatalos információs oldala: legfrissebb hírek, bejelentések, közelgő koncertek, megjelenések és elérhetőségek egy helyen.';
$activeNav = 'home';
$pathPrefix = '';
$extraCss = [];

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';

$allNews = db_get_all_news();
$latestNews = array_slice($allNews, 0, 6);

$upcomingConcerts = db_get_upcoming_concerts();
$featuredUpcomingConcerts = array_slice($upcomingConcerts, 0, 3);
$pastConcerts = db_get_past_concerts();

$allReleases = db_get_all_discography();
$latestReleases = array_slice($allReleases, 0, 3);

$allGallery = db_get_all_gallery();
$allTimeline = db_get_all_timeline();
?>

<main class="main-bg">
    <!-- KOMPAKT INFÓKÖZPONT FEJLÉC -->
    <section class="info-hub-header">
        <div class="container">
            <div class="info-hub-top text-center mx-auto">
                <span class="info-hub-pill">Hivatalos információs felület</span>
                <h1 class="info-hub-title mt-3 mb-3">
                    N/A &mdash; Hírek &amp; Információk
                </h1>
                <p class="info-hub-lead text-muted-custom mx-auto mb-4">
                    Aktuális bejelentések, koncertidőpontok, megjelenések és hivatalos elérhetőségek egy helyen.
                </p>

                <div class="info-hub-quick-nav d-flex flex-wrap justify-content-center gap-2 mb-4">
                    <a class="btn btn-custom btn-sm px-3 py-2" href="#hirek">Hírek</a>
                    <a class="btn btn-outline-custom btn-sm px-3 py-2" href="#koncertek">Koncertek</a>
                    <a class="btn btn-outline-custom btn-sm px-3 py-2" href="#megjelenesek">Megjelenések</a>
                    <a class="btn btn-outline-custom btn-sm px-3 py-2" href="galeria.php">Galéria</a>
                    <a class="btn btn-outline-custom btn-sm px-3 py-2" href="webshop.php">Webshop</a>
                    <a class="btn btn-outline-custom btn-sm px-3 py-2" href="kapcsolat.php">Kapcsolat</a>
                </div>
            </div>

            <!-- ÉLŐ INFORMÁCIÓS ÁTTEKINTŐ SÁV -->
            <div class="row g-3 info-hub-stats">
                <div class="col-6 col-lg-3">
                    <a href="#hirek" class="info-stat-card card-custom">
                        <span class="info-stat-value text-accent"><?= count($allNews) ?></span>
                        <span class="info-stat-label">Közzétett hír</span>
                    </a>
                </div>
                <div class="col-6 col-lg-3">
                    <a href="#koncertek" class="info-stat-card card-custom">
                        <span class="info-stat-value text-accent"><?= count($upcomingConcerts) ?></span>
                        <span class="info-stat-label">Közelgő koncert</span>
                    </a>
                </div>
                <div class="col-6 col-lg-3">
                    <a href="#megjelenesek" class="info-stat-card card-custom">
                        <span class="info-stat-value text-accent"><?= count($allReleases) ?></span>
                        <span class="info-stat-label">Kiadvány</span>
                    </a>
                </div>
                <div class="col-6 col-lg-3">
                    <a href="galeria.php" class="info-stat-card card-custom">
                        <span class="info-stat-value text-accent"><?= count($allGallery) ?></span>
                        <span class="info-stat-label">Galéria album</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- LEGFRISSEBB HÍREK & BEJELENTÉSEK -->
    <section class="home-news-section py-5" id="hirek">
        <div class="container py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3 border-bottom pb-4" style="border-color: var(--border-color) !important;">
                <div>
                    <p class="text-accent fw-bold text-uppercase mb-1" style="letter-spacing: 2px; font-size: 0.85rem;">
                        Aktuális bejelentések &amp; frissítések
                    </p>
                    <h2 class="section-title text-accent mb-0" style="font-size: clamp(1.8rem, 4vw, 2.6rem);">
                        Legfrissebb hírek
                    </h2>
                </div>
                <div>
                    <a class="btn btn-custom d-inline-flex align-items-center gap-2" href="hirek.php">
                        <span>Összes hír</span>
                        <svg class="line-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="row g-4" id="homeNewsContainer">
                <?php if (empty($latestNews)): ?>
                    <div class="col-12">
                        <div class="card card-custom info-empty-card text-center p-4">
                            <p class="text-muted-custom mb-0">Jelenleg nincs közzétett hír vagy bejelentés.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($latestNews as $item): ?>
                        <div class="col-lg-4 col-md-6">
                            <article class="card card-custom h-100 news-top-card">
                                <?php
                                    $img = trim($item['image'] ?? '');
                                    $hasRealImage = (!empty($img) && stripos($img, 'news-default.svg') === false);
                                ?>
                                <?php if ($hasRealImage): ?>
                                    <div class="card-image-box">
                                        <img src="<?= e(normalize_image_url($img)) ?>" alt="<?= e($item['title']) ?>" class="card-img-top news-card-image" loading="lazy" decoding="async" />
                                    </div>
                                <?php endif; ?>
                                <div class="card-body d-flex flex-column p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
                                        <span class="badge bg-secondary"><?= e($item['type']) ?></span>
                                        <small class="news-date text-muted-custom">
                                            <svg class="line-icon me-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px; display: inline-block; vertical-align: -1px;">
                                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                                <line x1="3" y1="10" x2="21" y2="10"></line>
                                            </svg>
                                            <?= format_hungarian_date($item['date']) ?>
                                        </small>
                                    </div>
                                    <h3 class="card-title text-accent h5 mb-3 fw-bold"><?= e($item['title']) ?></h3>
                                    <p class="card-text text-muted-custom flex-grow-1 mb-0" style="line-height: 1.6;">
                                        <?= nl2br(e($item['text'])) ?>
                                    </p>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- KÖZELGŐ KONCERTEK & FELLÉPÉSINFÓK -->
    <section class="py-5 section-bg" id="koncertek">
        <div class="container py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3 border-bottom pb-4" style="border-color: var(--border-color) !important;">
                <div>
                    <p class="text-accent fw-bold text-uppercase mb-1" style="letter-spacing: 2px; font-size: 0.85rem;">
                        Időpontok, helyszínek &amp; belépés
                    </p>
                    <h2 class="section-title text-accent mb-0" style="font-size: clamp(1.8rem, 4vw, 2.6rem);">
                        Közelgő koncertek
                    </h2>
                </div>
                <div>
                    <a class="btn btn-custom d-inline-flex align-items-center gap-2" href="koncertek.php">
                        <span>Összes koncert</span>
                        <svg class="line-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

            <?php if (empty($featuredUpcomingConcerts)): ?>
                <div class="card card-custom info-empty-card p-4 p-md-5">
                    <div class="row align-items-center g-4">
                        <div class="col-md-8">
                            <h3 class="h5 text-accent fw-bold mb-2">
                                Jelenleg nincs bejelentett közelgő koncertdátum
                            </h3>
                            <p class="text-muted-custom mb-0">
                                Amint új időpont, helyszín vagy jegyinformáció kerül kiírásra, azonnal közzétesszük itt és a Koncertek oldalon.
                                <?php if (!empty($pastConcerts)): ?>
                                    A korábbi események (<?= count($pastConcerts) ?> lezajlott koncert) visszakereshetők az archívumban.
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <a class="btn btn-custom" href="koncertek.php">
                                Koncertinfók megnyitása
                            </a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($featuredUpcomingConcerts as $concert): ?>
                        <div class="col-lg-4 col-md-6">
                            <article class="card card-custom h-100 info-concert-card">
                                <div class="card-body d-flex flex-column p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
                                        <span class="badge bg-secondary">
                                            <?= e(get_status_text($concert['status'] ?? 'open')) ?>
                                        </span>
                                        <small class="news-date">
                                            <?= format_hungarian_date($concert['date']) ?>
                                            <?php if (!empty($concert['time'])): ?>
                                                &bull; <?= e($concert['time']) ?>
                                            <?php endif; ?>
                                        </small>
                                    </div>

                                    <h3 class="card-title text-accent h5 fw-bold mb-3">
                                        <?= e($concert['title']) ?>
                                    </h3>

                                    <ul class="info-meta-list flex-grow-1 mb-4">
                                        <li>
                                            <span>Helyszín:</span>
                                            <?= e($concert['place'] ?: 'Nincs megadva') ?>
                                        </li>
                                        <?php if (!empty($concert['address'])): ?>
                                            <li>
                                                <span>Cím:</span>
                                                <?= e($concert['address']) ?>
                                            </li>
                                        <?php endif; ?>
                                        <?php if (!empty($concert['entry'])): ?>
                                            <li>
                                                <span>Belépés:</span>
                                                <?= e($concert['entry']) ?>
                                            </li>
                                        <?php endif; ?>
                                        <li>
                                            <span>Jegy:</span>
                                            <?= e(get_ticket_text($concert['ticketOption'] ?? 'no-ticket')) ?>
                                        </li>
                                    </ul>

                                    <div class="d-flex flex-wrap gap-2 mt-auto">
                                        <a class="btn btn-custom btn-sm flex-grow-1" href="koncertek.php">
                                            Részletek &amp; térkép
                                        </a>
                                        <?php if (!empty($concert['ticketLink'])): ?>
                                            <a class="btn btn-outline-custom btn-sm" href="<?= e($concert['ticketLink']) ?>" target="_blank" rel="noopener noreferrer">
                                                Jegyvásárlás
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- LEGFRISSEBB MEGJELENÉSEK (DISZKOGRÁFIA INFÓ) -->
    <section class="py-5" id="megjelenesek">
        <div class="container py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3 border-bottom pb-4" style="border-color: var(--border-color) !important;">
                <div>
                    <p class="text-accent fw-bold text-uppercase mb-1" style="letter-spacing: 2px; font-size: 0.85rem;">
                        Kiadványok, dallisták &amp; linkek
                    </p>
                    <h2 class="section-title text-accent mb-0" style="font-size: clamp(1.8rem, 4vw, 2.6rem);">
                        Legfrissebb megjelenések
                    </h2>
                </div>
                <div>
                    <a class="btn btn-custom d-inline-flex align-items-center gap-2" href="bandatagok.php">
                        <span>Teljes diszkográfia</span>
                        <svg class="line-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

            <?php if (empty($latestReleases)): ?>
                <div class="card card-custom info-empty-card text-center p-4">
                    <p class="text-muted-custom mb-0">Jelenleg nincs közzétett kiadvány a diszkográfiában.</p>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($latestReleases as $release):
                        $tracks = $release['tracks'] ?? [];
                        $trackCount = count($tracks);
                        $catLabel = get_discography_category_label($release['category'] ?? 'lemez');
                        $detailUrl = 'bandatagok.php?kiadvany=' . (int)$release['id'];
                        $cover = trim($release['cover_image'] ?? '');
                    ?>
                        <div class="col-lg-4 col-md-6">
                            <article class="card card-custom h-100 news-top-card">
                                <?php if (!empty($cover)): ?>
                                    <div class="card-image-box">
                                        <img src="<?= e(normalize_image_url($cover)) ?>" alt="<?= e($release['title']) ?> borító" class="card-img-top news-card-image" loading="lazy" decoding="async" />
                                    </div>
                                <?php endif; ?>
                                <div class="card-body d-flex flex-column p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
                                        <span class="badge bg-secondary"><?= e($catLabel) ?></span>
                                        <small class="news-date">
                                            <?= format_hungarian_date($release['release_date']) ?> &bull; <?= $trackCount ?> dal
                                        </small>
                                    </div>

                                    <h3 class="card-title text-accent h5 fw-bold mb-2">
                                        <?= e($release['title']) ?>
                                    </h3>

                                    <p class="card-text text-muted-custom flex-grow-1 mb-4" style="line-height: 1.6;">
                                        <?= nl2br(e($release['description'] ?: 'Nyisd meg a kiadványt a dallista és további adatok megtekintéséhez.')) ?>
                                    </p>

                                    <a class="btn btn-custom w-100 mt-auto" href="<?= e($detailUrl) ?>">
                                        Dallista &amp; részletek
                                    </a>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- TOVÁBBI INFORMÁCIÓS OLDALAK & HIVATALOS ELÉRHETŐSÉGEK -->
    <section class="py-5 section-bg" id="csatornak">
        <div class="container py-3">
            <div class="mb-4 border-bottom pb-4" style="border-color: var(--border-color) !important;">
                <p class="text-accent fw-bold text-uppercase mb-1" style="letter-spacing: 2px; font-size: 0.85rem;">
                    Gyors elérés
                </p>
                <h2 class="section-title text-accent mb-0" style="font-size: clamp(1.8rem, 4vw, 2.6rem);">
                    További oldalak &amp; elérhetőségek
                </h2>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="card card-custom page-link-card h-100">
                        <div class="card-body d-flex flex-column p-4">
                            <h3 class="card-title text-accent h5 fw-bold">Galéria</h3>
                            <p class="card-text text-muted-custom flex-grow-1">
                                Feltöltött fotóalbumok és vizuális anyagok (<?= count($allGallery) ?> album).
                            </p>
                            <a class="btn btn-custom mt-2" href="galeria.php">Megnyitás</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card card-custom page-link-card h-100">
                        <div class="card-body d-flex flex-column p-4">
                            <h3 class="card-title text-accent h5 fw-bold">Webshop</h3>
                            <p class="card-text text-muted-custom flex-grow-1">
                                Hivatalos merch, kiadványok, szállítási és rendelési információk.
                            </p>
                            <a class="btn btn-custom mt-2" href="webshop.php">Webshop</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card card-custom page-link-card h-100">
                        <div class="card-body d-flex flex-column p-4">
                            <h3 class="card-title text-accent h5 fw-bold">Timeline</h3>
                            <p class="card-text text-muted-custom flex-grow-1">
                                Rögzített események és dátumok időrendi listája (<?= count($allTimeline) ?> bejegyzés).
                            </p>
                            <a class="btn btn-custom mt-2" href="timeline.php">Megnyitás</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card card-custom page-link-card h-100">
                        <div class="card-body d-flex flex-column p-4">
                            <h3 class="card-title text-accent h5 fw-bold">Kapcsolat</h3>
                            <p class="card-text text-muted-custom flex-grow-1">
                                Hivatalos e-mail (naband2026@gmail.com), közösségi linkek és közvetlen üzenetküldés.
                            </p>
                            <a class="btn btn-custom mt-2" href="kapcsolat.php">Elérhetőségek</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
