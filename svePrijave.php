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
    <section class="admin-prijave-okvir">
        <!-- Gornja kartica: filtriranje po Statusu, Opštini i Mesnoj zajednici -->
        <div class="forma-kartica admin-prijave-filter-kartica">
            <h1 class="forma-naslov">Sve prijave</h1>

            <form action="#" method="get" class="admin-stabla-filter-forma">
                <div class="admin-filter-mreza">
                    <div class="forma-grupa">
                        <label for="filter-status-prijave">Status</label>
                        <select id="filter-status-prijave" name="status" class="forma-select">
                            <option value="svi" selected>Svi statusi</option>
                            <option value="novo">Novo</option>
                            <option value="poslato">Poslato</option>
                            <option value="reseno">Rešeno</option>
                        </select>
                    </div>

                    <div class="forma-grupa">
                        <label for="filter-opstina-prijave">Opština</label>
                        <select id="filter-opstina-prijave" name="opstina" class="forma-select">
                            <option value="sve" selected>Sve opštine</option>
                            <option value="zvezdara">Zvezdara</option>
                            <option value="stari-grad">Stari Grad</option>
                            <option value="vracar">Vračar</option>
                            <option value="novi-beograd">Novi Beograd</option>
                            <option value="palilula">Palilula</option>
                        </select>
                    </div>

                    <div class="forma-grupa">
                        <label for="filter-mz-prijave">Mesna zajednica</label>
                        <select id="filter-mz-prijave" name="mesna_zajednica" class="forma-select">
                            <option value="sve" selected>Sve mesne zajednice</option>
                            <option value="bulbulder">MZ Bulbulder</option>
                            <option value="lipov-lad">MZ Lipov lad</option>
                            <option value="vukov-spomenik">MZ Vukov spomenik</option>
                            <option value="zvezdara">MZ Zvezdara</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="forma-dugme">Prikaži</button>
            </form>
        </div>

        <!-- Donja kartica: tabela prijava -->
        <div class="forma-kartica admin-prijave-tabela-kartica">
            <h2 class="forma-naslov">Spisak prijava</h2>

            <div class="tabela-wrapper">
                <table class="stablovnik-tabela admin-prijave-tabela">
                    <thead>
                        <tr>
                            <th>Slika (mala)</th>
                            <th>Tip problema</th>
                            <th>Datum</th>
                            <th>Status</th>
                            <th>Prijavio</th>
                            <th>Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <img src="images/prijave/grana-mala.jpg" alt="Pala ili napukla grana" class="tabela-mala-slika">
                            </td>
                            <td>Pala ili napukla grana</td>
                            <td>01.12.2026.</td>
                            <td><span class="prijava-status status-novo">Novo</span></td>
                            <td>Marko Petrović</td>
                            <td>
                                <div class="tabela-akcije">
                                    <a href="admin-azuriraj-prijavu.html" class="tabela-akcija-dugme akcija-azuriraj">Ažuriraj</a>
                                    <button type="button" class="tabela-akcija-dugme akcija-obrisi">Obriši</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <img src="images/prijave/osuseno-mala.jpg" alt="Osušeno stablo" class="tabela-mala-slika">
                            </td>
                            <td>Osušeno stablo</td>
                            <td>28.11.2026.</td>
                            <td><span class="prijava-status status-poslato">Poslato</span></td>
                            <td>Jelena Jovanović</td>
                            <td>
                                <div class="tabela-akcije">
                                    <a href="admin-azuriraj-prijavu.html" class="tabela-akcija-dugme akcija-azuriraj">Ažuriraj</a>
                                    <button type="button" class="tabela-akcija-dugme akcija-obrisi">Obriši</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <img src="images/prijave/orezivanje-mala.jpg" alt="Nepravilno orezivanje" class="tabela-mala-slika">
                            </td>
                            <td>Nepravilno orezivanje</td>
                            <td>19.11.2026.</td>
                            <td><span class="prijava-status status-resen">Rešeno</span></td>
                            <td>Nikola Nikolić</td>
                            <td>
                                <div class="tabela-akcije">
                                    <a href="admin-azuriraj-prijavu.html" class="tabela-akcija-dugme akcija-azuriraj">Ažuriraj</a>
                                    <button type="button" class="tabela-akcija-dugme akcija-obrisi">Obriši</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <img src="images/prijave/drugo-mala.jpg" alt="Drugo" class="tabela-mala-slika">
                            </td>
                            <td>Drugo</td>
                            <td>12.11.2026.</td>
                            <td><span class="prijava-status status-novo">Novo</span></td>
                            <td>Ana Stojanović</td>
                            <td>
                                <div class="tabela-akcije">
                                    <a href="admin-azuriraj-prijavu.html" class="tabela-akcija-dugme akcija-azuriraj">Ažuriraj</a>
                                    <button type="button" class="tabela-akcija-dugme akcija-obrisi">Obriši</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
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