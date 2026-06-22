<?php require 'db.php'; ?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restorant Gourmet - Shija e Vërtetë Italiane</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        /* HERO SECTION */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                        url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=1600') center/cover;
            min-height: 70vh;
            display: flex;
            align-items: center;
        }
        
        /* MENU CARDS */
        .menu-card {
            transition: all 0.3s ease;
            border-left: 4px solid #ffc107;
        }
        .menu-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(255, 193, 7, 0.2);
        }
        
        /* CATEGORY TITLES */
        .category-title {
            position: relative;
            display: inline-block;
        }
        .category-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 3px;
            background: #ffc107;
        }
        
        /* RESERVATION SECTION */
        .reservation-section {
            background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
            position: relative;
        }
        .reservation-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1600') center/cover;
            opacity: 0.1;
        }
        .reservation-section .container {
            position: relative;
            z-index: 1;
        }
        
        /* WHY CHOOSE US */
        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ffc107, #ff8c00);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2rem;
        }
        
        /* TESTIMONIALS */
        .testimonial-card {
            border-top: 3px solid #ffc107;
        }
        
        /* SMOOTH SCROLL */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="bg-dark text-light">

    <!-- ============================================ -->
    <!-- KAPITULLI 1: NAVBAR (NAVIGIMI) -->
    <!-- ============================================ -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-black shadow sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning fs-3" href="#">🍽️ Gourmet</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="#menu">Menu</a></li>
                    <li class="nav-item"><a class="nav-link" href="#why-us">Pse Ne</a></li>
                    <li class="nav-item"><a class="nav-link" href="#reservation">Rezervo</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Rreth Nesh</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimonials">Komentet</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Kontakt</a></li>
                </ul>
                <div>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <span class="me-3 text-light">
                            Mirëseerdhe, <strong class="text-warning"><?= htmlspecialchars($_SESSION['username']) ?></strong>
                        </span>
                        <?php if ($_SESSION['role'] == 'admin'): ?>
                            <a href="admin.php" class="btn btn-warning btn-sm me-2">⚙️ Paneli Admin</a>
                        <?php endif; ?>
                        <a href="logout.php" class="btn btn-outline-light btn-sm">🚪 Dil</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-warning btn-sm me-2">Hyr</a>
                        <a href="register.php" class="btn btn-warning btn-sm">Regjistrohu</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- ============================================ -->
    <!-- KAPITULLI 2: HERO (SEKSIONI KRYESOR) -->
    <!-- ============================================ -->
    <header class="hero text-center">
        <div class="container">
            <h1 class="display-2 text-warning fw-bold mb-3">Restorant Gourmet</h1>
            <p class="lead fs-3 mb-4">Shija e vërtetë e Italisë, në zemër të qytetit tuaj</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="#menu" class="btn btn-warning btn-lg px-5">🍕 Shiko Menunë</a>
                <a href="#reservation" class="btn btn-outline-warning btn-lg px-5">📅 Rezervo Tani</a>
            </div>
        </div>
    </header>

    <!-- ============================================ -->
    <!-- KAPITULLI 3: MENUJA (SEKSIONI I USHQIMEVE) -->
    <!-- ============================================ -->
    <section id="menu" class="container my-5 py-5">
        <div class="text-center mb-5">
            <h2 class="display-5 text-warning fw-bold">Menuja Jonë</h2>
            <p class="lead text-muted">Zgjidh nga specialitetet tona të përgatitura me dashuri</p>
        </div>
        
        <?php
        // Grupo ushqimet sipas kategorisë
        $categories = $pdo->query("SELECT DISTINCT category FROM menu_items ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
        
        if (empty($categories)):
        ?>
            <div class="alert alert-warning text-center">
                Menuja është bosh për momentin. Kthehuni së shpejti!
            </div>
        <?php else: ?>
            <?php foreach ($categories as $category): 
                $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE category = ? ORDER BY name");
                $stmt->execute([$category]);
                $items = $stmt->fetchAll();
            ?>
                <div class="mb-5">
                    <h4 class="text-warning category-title mb-4"><?= htmlspecialchars($category) ?></h4>
                    <div class="row">
                        <?php foreach ($items as $item): ?>
                            <div class="col-md-4 col-lg-3 mb-4">
                                <div class="card menu-card bg-secondary text-light h-100">
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title text-warning"><?= htmlspecialchars($item['name']) ?></h5>
                                        <p class="card-text flex-grow-1 small">
                                            <?= htmlspecialchars($item['description']) ?>
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center mt-auto">
                                            <p class="fs-4 text-warning fw-bold mb-0"><?= number_format($item['price'], 2) ?> €</p>
                                            <span class="badge bg-dark border border-warning"><?= htmlspecialchars($item['category']) ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <!-- ============================================ -->
    <!-- KAPITULLI 4: PSE TË NA ZGJIDHNI NE -->
    <!-- ============================================ -->
    <section id="why-us" class="bg-black py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 text-warning fw-bold">Pse të Na Zgjidhni Ne?</h2>
                <p class="lead text-muted">Arsyet pse Gourmet është zgjedhja e duhur</p>
            </div>
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <div class="feature-icon">👨‍🍳</div>
                    <h5 class="text-warning">Shefa Ekspertë</h5>
                    <p class="text-muted">Shefat tanë kanë përvojë ndërkombëtare dhe pasion për kuzhinën</p>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="feature-icon">🌿</div>
                    <h5 class="text-warning">Përbërës të Freskët</h5>
                    <p class="text-muted">Përdorim vetëm produkte 100% të freskëta dhe cilësore</p>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="feature-icon">🍷</div>
                    <h5 class="text-warning">Verëra të Përzgjedhura</h5>
                    <p class="text-muted">Koleksion i gjerë verërash italiane dhe shqiptare</p>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="feature-icon">🎉</div>
                    <h5 class="text-warning">Ambient Elegante</h5>
                    <p class="text-muted">Hapësirë e rehatshme për darka romantike dhe evento</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- KAPITULLI 5: REZERVIMI (SEKSION I VEÇANTË) -->
    <!-- ============================================ -->
    <section id="reservation" class="reservation-section py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 text-warning fw-bold">📅 Bëj një Rezervim</h2>
                <p class="lead text-muted">Rezervo tavolinën tënde online në pak sekonda</p>
            </div>

            <!-- NËN-KAPITULLI 5.1: MESAZHET E REZERVIMIT -->
            <?php if (isset($_GET['reserve']) && $_GET['reserve'] == 'success'): ?>
                <div class="alert alert-success alert-dismissible fade show text-center">
                    ✅ <strong>Sukses!</strong> Rezervimi juaj u regjistrua me sukses. Do t'ju kontaktojmë së shpejti për konfirmim.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif (isset($_GET['reserve']) && $_GET['reserve'] == 'error'): ?>
                <div class="alert alert-danger alert-dismissible fade show text-center">
                    ❌ <strong>Gabim:</strong> 
                    <?php 
                    if ($_GET['msg'] == 'fields') echo "Plotësoni të gjitha fushat e detyrueshme!";
                    elseif ($_GET['msg'] == 'toomany') echo "Numri maksimal i personave është 20!";
                    elseif ($_GET['msg'] == 'past') echo "Data nuk mund të jetë në të shkuarën!";
                    elseif ($_GET['msg'] == 'db') echo "Ndodhi një gabim në databazë. Provoni përsëri.";
                    else echo "Ndodhi një gabim i papritur. Provoni përsëri.";
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- NËN-KAPITULLI 5.2: FORMA E REZERVIMIT (PËR PËRDORUESIT E LOGUAR) -->
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="card bg-secondary border-warning shadow">
                            <div class="card-body p-4">
                                <h5 class="text-warning mb-4">Plotësoni formularin për rezervim</h5>
                                <form method="POST" action="reserve.php">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label text-warning fw-bold">Emri i Plotë *</label>
                                            <input type="text" name="guest_name" class="form-control bg-dark text-light" placeholder="p.sh. Arben Krasniqi" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label text-warning fw-bold">Numri i Telefonit *</label>
                                            <input type="tel" name="phone" class="form-control bg-dark text-light" placeholder="+355 69 123 4567" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label text-warning fw-bold">Data *</label>
                                            <input type="date" name="res_date" class="form-control bg-dark text-light" min="<?= date('Y-m-d') ?>" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label text-warning fw-bold">Ora *</label>
                                            <input type="time" name="res_time" class="form-control bg-dark text-light" min="11:00" max="22:30" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label text-warning fw-bold">Numri i Personave *</label>
                                            <input type="number" name="guests" class="form-control bg-dark text-light" min="1" max="20" value="2" required>
                                        </div>
                                        <div class="col-12">
                                            <div class="alert alert-info small">
                                                <strong>ℹ️ Shënim:</strong> Orari i restorantit është 11:00 - 23:00. Rezervimet e fundit pranohen deri në 22:30.
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-warning btn-lg w-100 mt-3">
                                                📅 Konfirmo Rezervimin
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            
            <!-- NËN-KAPITULLI 5.3: MESAZH PËR PËRDORUESIT E PA-LOGUAR -->
            <?php else: ?>
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="alert alert-warning text-center border-warning">
                            <h5 class="mb-3">🔒 Duhet të jeni të loguar për të bërë rezervim</h5>
                            <p class="mb-3">Ju lutem hyni në llogarinë tuaj ose krijoni një llogari të re për të vazhduar me rezervimin.</p>
                            <div class="d-flex justify-content-center gap-3">
                                <a href="login.php" class="btn btn-warning btn-lg">Hyr në Llogari</a>
                                <a href="register.php" class="btn btn-outline-warning btn-lg">Regjistrohu</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- KAPITULLI 6: RRETH NESH -->
    <!-- ============================================ -->
    <section id="about" class="container my-5 py-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="text-warning mb-4">Rreth Nesh</h2>
                <p class="lead">Që nga viti 2010, Restorant Gourmet ka sjellë shijen autentike të kuzhinës italiane në tryezën tuaj.</p>
                <p>Përdorim vetëm përbërës të freskët dhe receta tradicionale të trashëguara nga gjenerata në gjenerat. Çdo pjatë është një vepër arti e përgatitur me pasion nga shefat tanë të njohur ndërkombëtarisht.</p>
                <ul class="list-unstyled mt-4">
                    <li class="mb-2">✅ Përbërës 100% të freskët dhe lokalë</li>
                    <li class="mb-2">✅ Shefa me përvojë ndërkombëtare</li>
                    <li class="mb-2">✅ Ambient elegant dhe i rehatshëm</li>
                    <li class="mb-2">✅ Rezervime online 24/7</li>
                    <li class="mb-2">✅ Evente private dhe festa</li>
                </ul>
            </div>
            <div class="col-md-6 text-center">
                <div class="display-1 mb-3">👨‍🍳</div>
                <p class="text-warning fs-4 fst-italic">"Kuzhina është dashuri e bërë e dukshme"</p>
                <p class="text-muted small">- Chef Marco Rossi, Shefi Kryesor</p>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- KAPITULLI 7: KOMENTET E KLIENTËVE -->
    <!-- ============================================ -->
    <section id="testimonials" class="bg-black py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 text-warning fw-bold">Çfarë Thonë Klientët Tanë</h2>
                <p class="lead text-muted">Komentet e atyre që na kanë vizituar</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card testimonial-card bg-secondary h-100">
                        <div class="card-body">
                            <div class="text-warning mb-3">⭐⭐⭐⭐⭐</div>
                            <p class="fst-italic">"Ushqimi më i mirë italian që kam provuar ndonjëherë! Pica Margherita ishte e përsosur."</p>
                            <hr class="border-warning">
                            <p class="mb-0 fw-bold text-warning">Ana K.</p>
                            <small class="text-muted">Klient i rregullt</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card testimonial-card bg-secondary h-100">
                        <div class="card-body">
                            <div class="text-warning mb-3">⭐⭐⭐⭐⭐</div>
                            <p class="fst-italic">"Ambienti fantastik dhe shërbimi i shkëlqyer. Vend i përsosur për darka romantike."</p>
                            <hr class="border-warning">
                            <p class="mb-0 fw-bold text-warning">Arben M.</p>
                            <small class="text-muted">Vizitor i shpeshtë</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card testimonial-card bg-secondary h-100">
                        <div class="card-body">
                            <div class="text-warning mb-3">⭐⭐⭐⭐⭐</div>
                            <p class="fst-italic">"Pasta Carbonara ishte autentike! Ndihem sikur jam në Itali. Do të kthehem përsëri!"</p>
                            <hr class="border-warning">
                            <p class="mb-0 fw-bold text-warning">Elena B.</p>
                            <small class="text-muted">Kliente e re</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- KAPITULLI 8: KONTAKTI -->
    <!-- ============================================ -->
    <section id="contact" class="container my-5 py-5">
        <div class="text-center mb-5">
            <h2 class="display-5 text-warning fw-bold">Na Kontaktoni</h2>
            <p class="lead text-muted">Jemi gjithmonë të gatshëm t'ju shërbejmë</p>
        </div>
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card bg-black border-warning h-100">
                    <div class="card-body">
                        <div class="fs-1 mb-3">📍</div>
                        <h5 class="text-warning">Adresa</h5>
                        <p>Rruga e Durrësit, Nr. 123<br>Tiranë, Shqipëri</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card bg-black border-warning h-100">
                    <div class="card-body">
                        <div class="fs-1 mb-3">📞</div>
                        <h5 class="text-warning">Telefoni</h5>
                        <p>+355 69 123 4567<br>+355 4 234 5678</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card bg-black border-warning h-100">
                    <div class="card-body">
                        <div class="fs-1 mb-3">🕐</div>
                        <h5 class="text-warning">Orari</h5>
                        <p>E Hënë - E Diel<br>11:00 - 23:00</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- KAPITULLI 9: FOOTER (FUNDI I FAQES) -->
    <!-- ============================================ -->
    <footer class="bg-black text-center py-4 border-top border-warning">
        <div class="container">
            <p class="mb-2 text-warning fs-4">🍽️ Gourmet Restaurant</p>
            <p class="text-muted mb-2">© 2026 Të gjitha të drejtat e rezervuara.</p>
            <p class="text-muted small mb-0">Projekt i zhvilluar me PHP, MySQL & Bootstrap 5</p>
            <div class="mt-3">
                <a href="#" class="text-warning me-3">Facebook</a>
                <a href="#" class="text-warning me-3">Instagram</a>
                <a href="#" class="text-warning">TripAdvisor</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>