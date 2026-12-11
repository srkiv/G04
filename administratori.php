<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stablovnik</title>

    <!-- U <head> iznad tvog style.css -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <div id="sajt">
        <div id="zaglavlje">
            <!-- BLOK A: Logo levo, statistika desno -->
            <div id="A">
                <a href="index.html" class="tree-logo-wrapper" id="treeLogo" aria-label="Početna">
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
                        <li>
                            <a href="administratori.html"><span class="nav-mask"><span class="nav-tekst" data-text="Naslovna">Naslovna</span></span></a>
                        </li>
                        <li>
                            <a href="dodajStablo.html"><span class="nav-mask"><span class="nav-tekst" data-text="Dodaj stablo">Dodaj stablo</span></span></a>
                        </li>
                        <li>
                            <a href="prijaviProblem.html"><span class="nav-mask"><span class="nav-tekst" data-text="Prijavi problem">Prijavi problem</span></span></a>
                        </li>
                        <li class="ima-podmeni">
                            <a href="mesnaZajednica.html"><span class="nav-mask"><span class="nav-tekst" data-text="Lokacija">Lokacija</span></span></a>
                            <ul class="podmeni">
                                <li><a href="mesnaZajednica.html">Mesna zajednica</a></li>
                                <li><a href="opstina.html">Opština</a></li>
                                <li><a href="mojaLokacija.html">Moja lokacija</a></li>
                                <li><a href="podaciOMesnimZajednicama.html">Podaci o mesnim zajednicama</a></li>
                            </ul>
                        </li>
                        <li>
                            <a href="mapa.html"><span class="nav-mask"><span class="nav-tekst" data-text="Mapa">Mapa</span></span></a>
                        </li>
                        <li>
                            <a href="korisnici.html"><span class="nav-mask"><span class="nav-tekst" data-text="Korisnici">Korisnici</span></span></a>
                        </li>
                       
                        <li>
                            <a href="adminStablo.html"><span class="nav-mask"><span class="nav-tekst" data-text="Stabla">Stabla</span></span></a>
                        </li>
                        <li class="ima-podmeni">
                            <a href="sve-prijave.html"><span class="nav-mask"><span class="nav-tekst" data-text="Problemi">Problemi</span></span></a>
                            <ul class="podmeni">
                                <li><a href="svePrijave.html">Sve prijave</a></li>
                                <li><a href="emailPrijave.html">E-mail za prijave</a></li>
                            </ul>
                        </li>
                        <li>
                            <a href="index.html"><span class="nav-mask"><span class="nav-tekst" data-text="Izloguj se">Izloguj se</span></span></a>
                        </li>
                    </ul>
                </div>
        </div>

       <div id="content">
            <div id="map">
                <iframe src="https://www.openstreetmap.org/export/embed?bbox=20.171928405761722%2C44.686718319301704%2C20.745277404785156%2C44.90914343490729&amp;layer=mapnik" title="Mapa mesne zajednice"></iframe>

                <div id="top-panel">
                    <div class="mapaOpcije">
                        <select name="mesnaZajednica" id="mesnaZajednica">
                            <option value="" disabled selected hidden>Izaberi mesnu zajednicu</option>
                            <option value="1">MZ Stari Grad</option>
                            <option value="2">MZ Vracar</option>
                            <option value="3">MZ Novi Beograd</option>
                            <option value="4">MZ Zvezdara</option>
                        </select>
                        <button type="button" class="dugme">Prikazi</button>
                    </div>
                </div>

                <div class="bottom-panel">
                    <div class="stat-stavka">
                        <span class="stat-naslov">Broj stabala</span>
                        <span class="stat-vrednost" id="broj-stabala">0</span>
                    </div>

                    <div class="stat-stavka">
                        <span class="stat-naslov">Broj stanovnika</span>
                        <span class="stat-vrednost" id="broj-stanovnika">0</span>
                    </div>

                    <div class="stat-stavka">
                        <span class="stat-naslov">Stabala po stanovniku</span>
                        <span class="stat-vrednost" id="stabla-po-stanovniku">0.00</span>
                    </div>
                </div>
            </div>

            <div id="panel">
                <div class="stats">
                    <div class="opstine-heder">
                        <h3>Opštine</h3>
                    </div>

                    <div class="opstine-lista">
                        <a href="#novi-beograd" class="opstina-stavka">
                            <span class="opstina-naziv">Novi Beograd</span>
                            <span class="opstina-broj">10.260</span>
                        </a>
                        <a href="#palilula" class="opstina-stavka">
                            <span class="opstina-naziv">Palilula</span>
                            <span class="opstina-broj">4.150</span>
                        </a>
                        <a href="#zvezdara" class="opstina-stavka">
                            <span class="opstina-naziv">Zvezdara</span>
                            <span class="opstina-broj">3.680</span>
                        </a>
                        <a href="#vracar" class="opstina-stavka">
                            <span class="opstina-naziv">Vračar</span>
                            <span class="opstina-broj">3.160</span>
                        </a>
                        <a href="#cukarica" class="opstina-stavka">
                            <span class="opstina-naziv">Čukarica</span>
                            <span class="opstina-broj">2.940</span>
                        </a>
                        <a href="#vozdovac" class="opstina-stavka">
                            <span class="opstina-naziv">Voždovac</span>
                            <span class="opstina-broj">2.790</span>
                        </a>
                        <a href="#zemun" class="opstina-stavka">
                            <span class="opstina-naziv">Zemun</span>
                            <span class="opstina-broj">2.510</span>
                        </a>
                        <a href="#savski-venac" class="opstina-stavka">
                            <span class="opstina-naziv">Savski venac</span>
                            <span class="opstina-broj">2.180</span>
                        </a>
                        <a href="#rakovica" class="opstina-stavka">
                            <span class="opstina-naziv">Rakovica</span>
                            <span class="opstina-broj">1.640</span>
                        </a>
                        <a href="#stari-grad" class="opstina-stavka">
                            <span class="opstina-naziv">Stari grad</span>
                            <span class="opstina-broj">1.490</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div id="E">
                <div class="prijave-okvir">
                    <div class="prijave-heder">
                        <h2>Poslednje prijave problema</h2>
                    </div>

                    <div class="prijave-grid">
                        <article class="prijava-kartica">
                            <img src="images/ostecenoStablo.jpg" alt="Oštećeno stablo" class="prijava-slika">
                            <div class="prijava-info">
                                <span class="prijava-tip">Oštećeno stablo</span>
                                <span class="prijava-mz">MZ Stari Grad</span>
                                <time class="prijava-datum" datetime="2026-12-01">01.12.2026.</time>
                            </div>
                        </article>

                        <article class="prijava-kartica">
                            <img src="images/polomljenaGrana.jpg" alt="Polomljena grana" class="prijava-slika">
                            <div class="prijava-info">
                                <span class="prijava-tip">Polomljena grana</span>
                                <span class="prijava-mz">MZ Vračar</span>
                                <time class="prijava-datum" datetime="2026-11-30">30.11.2026.</time>
                            </div>
                        </article>

                        <article class="prijava-kartica">
                            <img src="images/suvoStablo.jpg" alt="Suvo stablo" class="prijava-slika">
                            <div class="prijava-info">
                                <span class="prijava-tip">Suvo stablo</span>
                                <span class="prijava-mz">MZ Novi Beograd</span>
                                <time class="prijava-datum" datetime="2026-11-29">29.11.2026.</time>
                            </div>
                        </article>

                        <article class="prijava-kartica">
                            <img src="images/ugrozenKroen.jpg" alt="Ugrožen koren" class="prijava-slika">
                            <div class="prijava-info">
                                <span class="prijava-tip">Ugrožen koren</span>
                                <span class="prijava-mz">MZ Zvezdara</span>
                                <time class="prijava-datum" datetime="2026-11-28">28.11.2026.</time>
                            </div>
                        </article>

                        <article class="prijava-kartica">
                            <img src="images/nagnutoStablo.jpg" alt="Nagnuto stablo" class="prijava-slika">
                            <div class="prijava-info">
                                <span class="prijava-tip">Nagnuto stablo</span>
                                <span class="prijava-mz">MZ Palilula</span>
                                <time class="prijava-datum" datetime="2026-11-27">27.11.2026.</time>
                            </div>
                        </article>
                    </div>
                </div>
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