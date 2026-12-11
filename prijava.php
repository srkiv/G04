<?php
session_start();

$dsn = "mysql:host=localhost;dbname=stabla;charset=utf8mb4";
$opcije = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, "root", "", $opcije);
} catch (PDOException $e) {
    die("Greška pri povezivanju sa bazom: " . $e->getMessage());
}

$greska = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $lozinka = $_POST['lozinka'] ?? '';

    if ($email === '' || $lozinka === '') {
        $greska = 'Molimo unesite e-mail i lozinku.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM Korisnici WHERE Email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $korisnik = $stmt->fetch();

        if ($korisnik) {
            $korisnikLower = array_change_key_case($korisnik, CASE_LOWER);

            $lozinkaIzBaze = $korisnikLower['lozinka']
                ?? $korisnikLower['lozinka_hash']
                ?? $korisnikLower['sifra']
                ?? $korisnikLower['password']
                ?? '';

            if ($lozinkaIzBaze === '') {
                foreach ($korisnik as $vrednost) {
                    if (is_string($vrednost) && str_starts_with($vrednost, '$2y$')) {
                        $lozinkaIzBaze = $vrednost;
                        break;
                    }
                }
            }

            if (
                $lozinkaIzBaze !== '' && (
                    password_verify($lozinka, $lozinkaIzBaze) ||
                    password_verify(trim($lozinka), $lozinkaIzBaze) ||
                    $lozinka === $lozinkaIzBaze
                )
            ) {
                $_SESSION['korisnik_email'] = $korisnikLower['email'] ?? $email;
                $_SESSION['korisnik_ime'] = $korisnikLower['ime'] ?? '';
                $_SESSION['korisnik_id'] = $korisnikLower['korisnikid'] ?? $korisnikLower['id'] ?? null;
                $_SESSION['uloga'] = $korisnikLower['uloga'] ?? '';

                header("Location: korisnik.php");
                exit;
            } else {
                $greska = 'Pogrešan e-mail ili lozinka.';
            }
        } else {
            $greska = 'Pogrešan e-mail ili lozinka.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stablovnik - Prijava</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <div id="sajt">
        <div id="zaglavlje">
            <!-- BLOK A: Logo levo, statistika desno -->
            <div id="A">
                <a href="index.php" class="tree-logo-wrapper" id="treeLogo" aria-label="Početna">
                    <div class="tree-icon-box">
                        <img src="images/tree (1).png" alt="Logo" class="bare-tree-img">
                        <svg class="canopy-overlay" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                            <circle class="leaf l1" cx="50" cy="14" r="26" fill="#4CAF50"/>
                            <circle class="leaf l6" cx="27" cy="10" r="23" fill="#66BB6A"/>
                            <circle class="leaf l7" cx="73" cy="10" r="23" fill="#66BB6A"/>
                            <circle class="leaf l11" cx="50" cy="2" r="21" fill="#43A047"/>

                            <circle class="leaf l2" cx="22" cy="25" r="21" fill="#43A047"/>
                            <circle class="leaf l3" cx="78" cy="24" r="21" fill="#43A047"/>
                            <circle class="leaf l4" cx="14" cy="39" r="18" fill="#66BB6A"/>
                            <circle class="leaf l5" cx="86" cy="36" r="18" fill="#66BB6A"/>
                            <circle class="leaf l8" cx="50" cy="34" r="23" fill="#2E7D32"/>
                            <circle class="leaf l9" cx="28" cy="43" r="17" fill="#388E3C"/>
                            <circle class="leaf l10" cx="72" cy="42" r="17" fill="#388E3C"/>

                            <circle class="flower f1" cx="48" cy="4" r="3.5" fill="#FF80AB"/>
                            <circle class="flower f2" cx="24" cy="12" r="4" fill="#FCE4EC"/>
                            <circle class="flower f3" cx="76" cy="12" r="3.5" fill="#FF4081"/>
                            <circle class="flower f4" cx="62" cy="28" r="4" fill="#FF80AB"/>
                            <circle class="flower f5" cx="30" cy="32" r="3.5" fill="#FCE4EC"/>
                            <circle class="flower f6" cx="84" cy="34" r="3.5" fill="#FF4081"/>
                            <circle class="flower f7" cx="15" cy="37" r="3.5" fill="#FF80AB"/>
                            <circle class="flower f8" cx="50" cy="40" r="3.5" fill="#FCE4EC"/>
                        </svg>
                    </div>
                    <span class="logo-title">Stablovnik</span>
                </a>

                <div class="statistika-okvir">
                    <div class="stat-box">
                        <span class="stat-broj">12.480</span>
                        <span class="stat-tekst">Ukupno stabala</span>
                    </div>

                    <div class="stat-box">
                        <span class="stat-broj prijave">34</span>
                        <span class="stat-tekst">Otvorenih prijava</span>
                    </div>
                </div>
            </div>

            <!-- BLOK B: Navigacija -->
            <div id="B">
                <input type="checkbox" id="meni-toggle">
                <label for="meni-toggle" class="meni-ikona">&#9776;</label>

                <ul class="nav-lista">
                    <li><a href="index.php"><span class="nav-mask"><span class="nav-tekst" data-text="Naslovna">Naslovna</span></span></a></li>
                    <li><a href="mapa.php"><span class="nav-mask"><span class="nav-tekst" data-text="Mapa">Mapa</span></span></a></li>
                    <li><a href="registracija.php"><span class="nav-mask"><span class="nav-tekst" data-text="Registruj se">Registruj se</span></span></a></li>
                    <li><a href="prijava.php"><span class="nav-mask"><span class="nav-tekst" data-text="Uloguj se">Uloguj se</span></span></a></li>
                </ul>
            </div>
        </div>

        <div id="content">
            <section class="forma-okvir">
                <div class="forma-kartica">
                    <h1 class="forma-naslov">Prijava</h1>

                    <?php if ($greska !== ''): ?>
                        <p class="forma-greska" style="color: #d32f2f; margin-bottom: 15px; text-align: center;">
                            <?= htmlspecialchars($greska) ?>
                        </p>
                    <?php endif; ?>

                    <form action="prijava.php" method="post" class="stablovnik-forma">
                        <div class="polje-grupa">
                            <label for="email">E-mail</label>
                            <input type="email" id="email" name="email" placeholder="ime.prezime@primer.rs" value="<?= htmlspecialchars($email ?? '') ?>" required>
                        </div>

                        <div class="polje-grupa">
                            <label for="lozinka">Lozinka</label>
                            <input type="password" id="lozinka" name="lozinka" placeholder="Unesite lozinku" required>
                        </div>

                        <button type="submit" class="forma-dugme">Uloguj se</button>

                        <p class="forma-footer-link">
                            Nemate nalog? <a href="registracija.php">Registracija</a>
                        </p>
                    </form>
                </div>
            </section>
        </div>

        <footer id="F">
            <div class="futer-okvir">
                <div class="futer-brend">
                    <span class="futer-naziv">Stablovnik</span>
                    <span class="futer-opis">Evidencija gradskog drveća i prijava problema</span>
                </div>

                <div class="futer-kontakt">
                    <span class="futer-labela">Kontakt:</span>
                    <a href="mailto:kontakt@stablovnik.rs" class="futer-email">kontakt@stablovnik.rs</a>
                </div>
            </div>
        </footer>
    </div>

    <script src="script/script.js"></script>
</body>
</html>