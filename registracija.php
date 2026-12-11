<?php
session_start();

// Ako je korisnik već ulogovan, nema potrebe da ponovo otvara registraciju
if (isset($_SESSION['id_korisnika'])) {
    header("Location: index.php");
    exit;
}

$pdo = new PDO(
    "mysql:host=localhost;dbname=Stabla;charset=utf8mb4",
    "root",
    "",
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);

$greska = '';
$uspeh = '';

// Brojači za zaglavlje (Blok A) iz baze
$ukupnoStabala = $pdo->query("SELECT COUNT(*) FROM Stabla")->fetchColumn();
$otvorenihPrijava = $pdo->query("SELECT COUNT(*) FROM Problemi WHERE Status = 'otvoren'")->fetchColumn();

// Obrada forme preko $_POST kada korisnik klikne "Registruj se"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ime            = trim($_POST['ime'] ?? '');
    $prezime        = trim($_POST['prezime'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $telefon        = trim($_POST['telefon'] ?? '');
    $lozinka        = $_POST['lozinka'] ?? '';
    $ponoviLozinku  = $_POST['ponovi_lozinku'] ?? '';

    if ($ime === '' || $prezime === '' || $email === '' || $lozinka === '') {
        $greska = 'Sva obavezna polja moraju biti popunjena.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $greska = 'Unesite ispravnu e-mail adresu.';
    } elseif ($lozinka !== $ponoviLozinku) {
        $greska = 'Lozinke se ne poklapaju.';
    } elseif (mb_strlen($lozinka) < 8) {
        $greska = 'Lozinka mora imati najmanje 8 znakova.';
    } else {
        // Provera da li isti e-mail već postoji u bazi
        $provera = $pdo->prepare("SELECT IDKorisnika FROM Korisnici WHERE Email = :email");
        $provera->execute([':email' => $email]);

        if ($provera->fetch()) {
            $greska = 'Korisnik sa ovom e-mail adresom već postoji.';
        } else {
            $hesiranaLozinka = password_hash($lozinka, PASSWORD_DEFAULT);
            $telefonZaBazu = ($telefon !== '') ? $telefon : null;

            $sql = "INSERT INTO Korisnici (Ime, Prezime, Email, Telefon, Lozinka, Uloga) 
                    VALUES (:ime, :prezime, :email, :telefon, :lozinka, 'korisnik')";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':ime'     => $ime,
                ':prezime' => $prezime,
                ':email'   => $email,
                ':telefon' => $telefonZaBazu,
                ':lozinka' => $hesiranaLozinka
            ]);

            $uspeh = 'Uspešno ste se registrovali! Sada možete da se prijavite.';
            $ime = $prezime = $email = $telefon = '';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stablovnik - Registracija</title>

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
                        <span class="stat-broj"><?= number_format($ukupnoStabala, 0, ',', '.') ?></span>
                        <span class="stat-tekst">Ukupno stabala</span>
                    </div>

                    <div class="stat-box">
                        <span class="stat-broj prijave"><?= $otvorenihPrijava ?></span>
                        <span class="stat-tekst">Otvorenih prijava</span>
                    </div>
                </div>
            </div>

            <!-- BLOK B: Navigacija (za neulogovanog posetioca) -->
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
                    <h1 class="forma-naslov">Registracija</h1>

                    <?php if ($greska !== ''): ?>
                        <p style="color: #c62828; background: #ffebee; padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; font-weight: 600;">
                            <?= htmlspecialchars($greska) ?>
                        </p>
                    <?php endif; ?>

                    <?php if ($uspeh !== ''): ?>
                        <p style="color: #2e7d32; background: #e8f5e9; padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; font-weight: 600;">
                            <?= htmlspecialchars($uspeh) ?> <a href="prijava.php" style="text-decoration: underline;">Prijavi se ovde</a>.
                        </p>
                    <?php endif; ?>

                    <form action="registracija.php" method="post" class="stablovnik-forma">
                        <div class="polje-grupa">
                            <label for="ime">Ime</label>
                            <input type="text" id="ime" name="ime" placeholder="Unesite Ime"  required>
                        </div>

                        <div class="polje-grupa">
                            <label for="prezime">Prezime</label>
                            <input type="text" id="prezime" name="prezime" placeholder="Unesite Prezime"  required>
                        </div>

                        <div class="polje-grupa">
                            <label for="email">E-mail</label>
                            <input type="email" id="email" name="email" placeholder="ime.prezime@primer.rs" required>
                        </div>

                        <div class="polje-grupa">
                            <label for="telefon">Telefon <span class="napomena-polja">(nije obavezno)</span></label>
                            <input type="tel" id="telefon" name="telefon" placeholder="+381xx/xxx-xxxx" >
                        </div>

                        <div class="polje-grupa">
                            <label for="lozinka">Lozinka (min. 8 znakova)</label>
                            <input type="password" id="lozinka" name="lozinka" minlength="8" placeholder="Najmanje 8 znakova" required>
                        </div>

                        <div class="polje-grupa">
                            <label for="ponovi-lozinku">Ponovi lozinku</label>
                            <input type="password" id="ponovi-lozinku" name="ponovi_lozinku" minlength="8" placeholder="Ponovite lozinku" required>
                        </div>

                        <button type="submit" class="forma-dugme">Registruj se</button>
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