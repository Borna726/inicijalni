<!-- TSD-4RT | BZ | 13.10.2026. -->
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberGuard Solutions | Profesionalna Informacijska Sigurnost</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- ZAGLAVLJE -->
    <?php include "zaglavlje.php"; ?>

    <!-- NASLOVNA (HERO) SEKCIJA -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Osigurajte svoju digitalnu budućnost uz <span>vrhunsku zaštitu</span></h1>
            <p>Štitimo vaše poslovne podatke od naprednih cyber prijetnji. Strateška rješenja, 24/7 nadzor i potpuna usklađenost za stabilno poslovanje.</p>
            <a href="#contact" class="cta-btn hero-cta">Zatražite procjenu rizika</a>
        </div>
        <div class="hero-image">
            <i class="fa-solid fa-user-shield"></i>
        </div>
    </section>

    <!-- USLUGE I CJENIK -->
    <?php
    $cijenaPoRacunalu = 12.0; 
    $popustPostotak = 10;    
    $pragZaPopust = 20;      
    ?>
    <section id="services">
        <div class="section-title">
            <h2>Naše Usluge</h2>
            <p>Sveobuhvatna rješenja informacijske sigurnosti prilagođena vašim potrebama</p>
        </div>

        <div class="pricing-container" style="margin-top: 2rem;">
    <h3>Mjesečno održavanje računala</h3>
    <table class="odrzavanje-tablica">
        <thead>
            <tr>
                <th>Broj računala</th>
                <th>Mjesečno</th>
            </tr>
        </thead>
        <tbody>
            <?php for ($brojRacunala = 5; $brojRacunala <= 50; $brojRacunala += 5): ?>
                <?php
                $ukupanIznos = $brojRacunala * $cijenaPoRacunalu;
                $imaPopust = ($brojRacunala >= $pragZaPopust);

                if ($imaPopust) {
                    $ukupanIznos = $ukupanIznos * (1 - $popustPostotak / 100);
                }

                $ispisIznosa = number_format($ukupanIznos, 2, ',', '.') . ' €';
                $klasaReda = $imaPopust ? ' class="popust-aktivan"' : '';
                ?>
                <tr<?= $klasaReda ?>>
                    <td><?= $brojRacunala ?></td>
                    <td><?= $ispisIznosa ?></td>
                </tr>
            <?php endfor; ?>
        </tbody>
    </table>
</div>

        <div class="services-grid">
            <div class="service-card">
                <i class="fa-solid fa-bug"></i>
                <h3>Penetracijsko Testiranje</h3>
                <p>Simuliramo stvarne napade na vaš sustav kako bismo otkrili ranjivosti prije nego što ih zlonamjerni hakeri iskoriste.</p>
            </div>
            <div class="service-card">
                <i class="fa-solid fa-network-wired"></i>
                <h3>SOC Nadzor (24/7)</h3>
                <p>Kontinuirani nadzor mrežnog prometa i detekcija prijetnji u stvarnom vremenu s brzom reakcijom našeg tima stručnjaka.</p>
            </div>
            <div class="service-card">
                <i class="fa-solid fa-file-shield"></i>
                <h3>ISO 27001 Usklađenost</h3>
                <p>Pomažemo vam u postizanju međunarodnih standarda sigurnosti podataka i implementaciji sigurnosnih politika.</p>
            </div>
        </div>

        <div class="section-title pricing-title-spacing">
            <h2>Tablica Cijena</h2>
            <p>Transparentni paketi prilagođeni veličini vaše organizacije</p>
        </div>

        <div class="pricing-container">
            <table>
                <thead>
                    <tr>
                        <th>Paket / Usluga</th>
                        <th>Ciljana Publika</th>
                        <th>Osnovne Značajke</th>
                        <th>Cijena</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Osnovni Audit</td>
                        <td>Male tvrtke (do 20 zaposlenih)</td>
                        <td>Vulnerability scan, osnovni izvještaj i preporuke</td>
                        <td>1.200 EUR</td>
                    </tr>
                    <tr>
                        <td>Napredna Zaštita</td>
                        <td>Srednje tvrtke</td>
                        <td>Penetracijski test (web + mreža) + edukacija zaposlenika</td>
                        <td>3.500 EUR</td>
                    </tr>
                    <tr>
                        <td>Enterprise SOC</td>
                        <td>Veliki sustavi i korporacije</td>
                        <td>24/7 nadzor, detekcija prijetnji, incident response i SIEM</td>
                        <td>Na upit</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- O NAMA -->
    <section id="about">
        <div class="section-title">
            <h2>Stvarni Ljudski Faktor Iza Sigurnosti</h2>
            <p>Upoznajte naš stručni tim s međunarodnim certifikatima i dugogodišnjim iskustvom</p>
        </div>

        <div class="team-grid">
            <div class="team-member">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=500&q=80" alt="Ana Horvat">
                <div class="team-info">
                    <h3>Ana Horvat, CISSP</h3>
                    <span>Direktorica i Glavni Sigurnosni Arhitekt</span>
                    <p>Preko 12 godina iskustva u kibernetičkoj obrani ključnih nacionalnih infrastruktura i financijskih institucija.</p>
                </div>
            </div>
            <div class="team-member">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=500&q=80" alt="Marko Kovač">
                <div class="team-info">
                    <h3>Marko Kovač, CEH</h3>
                    <span>Voditelj Odjela za Etičko Haking</span>
                    <p>Specijalist za napredno penetracijsko testiranje i analizu zlonamjernog softvera (malware-a).</p>
                </div>
            </div>
            <div class="team-member">
                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=500&q=80" alt="Ivana Babić">
                <div class="team-info">
                    <h3>Ivana Babić, CISA</h3>
                    <span>Stručnjakinja za Usklađenost i Reviziju</span>
                    <p>Stručnjak za ISO 27001 standarde, procjenu rizika i usklađenost s regulatornim okvirom (NIS2, GDPR).</p>
                </div>
            </div>
        </div>
    </section>

    <!-- NOVOSTI I TRENUTNI TRENDOVI -->
    <section id="news">
        <div class="section-title">
            <h2>Trendovi, Incidenti i Upute</h2>
            <p>Ostanite informirani o najnovijim ranjivostima i savjetima za zaštitu</p>
        </div>

        <div class="blog-grid">
            <div class="blog-card">
                <div class="blog-content">
                    <span class="blog-date">10. Ožujak 2026.</span>
                    <h3>Analiza nedavnog porasta phishing napada usmjerenih na fin. sektore</h3>
                    <p>Pregled najnovijih tehnika socijalnog inženjeringa koje koriste napadači te smjernice kako prepoznati lažne poruke elektroničke pošte.</p>
                    <a href="#contact" class="read-more">Pročitajte više <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="blog-card">
                <div class="blog-content">
                    <span class="blog-date">28. Veljača 2026.</span>
                    <h3>Vodič: Kako izraditi učinkovit plan oporavka nakon incidenta (Incident Response)</h3>
                    <p>Korak po korak vodič za tvrtke kako reagirati u prvih sat vremena nakon što se otkrije povreda podataka ili ransomware napad.</p>
                    <a href="#contact" class="read-more">Pročitajte više <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="blog-card">
                <div class="blog-content">
                    <span class="blog-date">15. Veljača 2026.</span>
                    <h3>Nova Zero-Day ranjivost u popularnim mrežnim usmjerivačima</h3>
                    <p>Hitne upute proizvođačima i administratorima mreža o primjeni zakrpa i mitigaciji rizika od neovlaštenog pristupa sustavima.</p>
                    <a href="#contact" class="read-more">Pročitajte više <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- KONTAKT SEKCIJA -->
    <section id="contact">
        <div class="section-title">
            <h2>Kontaktirajte Nas</h2>
            <p>Pošaljite nam upit i naš stručni tim javit će vam se u najkraćem mogućem roku</p>
        </div>

        <div class="contact-wrapper">
            <form class="contact-form" id="contactForm">
                <div class="form-group">
                    <label for="name">Ime i prezime *</label>
                    <input type="text" id="name" placeholder="Unesite vaše ime">
                    <div class="error-msg" id="nameError">Molimo unesite vaše ime.</div>
                </div>
                <div class="form-group">
                    <label for="email">Email adresa *</label>
                    <input type="email" id="email" placeholder="vas.email@tvrtka.com">
                    <div class="error-msg" id="emailError">Molimo unesite valjanu email adresu.</div>
                </div>
                <div class="form-group">
                    <label for="company">Naziv tvrtke *</label>
                    <input type="text" id="company" placeholder="Unesite naziv tvrtke">
                    <div class="error-msg" id="companyError">Molimo unesite naziv tvrtke.</div>
                </div>
                <div class="form-group">
                    <label for="message">Poruka / Opis upita *</label>
                    <textarea id="message" rows="4" placeholder="Napišite nam kako vam možemo pomoći..."></textarea>
                    <div class="error-msg" id="messageError">Molimo unesite poruku.</div>
                </div>
                <button type="submit" class="submit-btn">Pošalji poruku</button>
                <div class="success-msg" id="successMsg">Poruka je uspješno poslana! Hvala na upitu.</div>
            </form>

            <div class="map-container">
                <i class="fa-solid fa-map-location-dot"></i>
                <h3>Naša Lokacija</h3>
                <p class="map-subtitle">Sigurnosni operativni centar (SOC)</p>
                <p class="map-address">Ulica grada Vukovara 269<br>10000 Zagreb, Hrvatska</p>
                <div class="map-contact-info">
                    <i class="fa-solid fa-phone"></i> +385 1 555 0192<br>
                    <i class="fa-solid fa-envelope map-envelope"></i> support@cyberguard.hr
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <?php include "podnozje.php" ?>

    <!-- JAVASCRIPT ZA VALIDACIJU I MOBILNI IZBORNIK -->
    <script>
        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const navMenu = document.getElementById('navMenu');

        hamburgerBtn.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });

        document.querySelectorAll('nav a').forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
            });
        });

        const contactForm = document.getElementById('contactForm');
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            let isValid = true;
            
            const name = document.getElementById('name');
            const email = document.getElementById('email');
            const company = document.getElementById('company');
            const message = document.getElementById('message');
            
            const nameError = document.getElementById('nameError');
            const emailError = document.getElementById('emailError');
            const companyError = document.getElementById('companyError');
            const messageError = document.getElementById('messageError');
            const successMsg = document.getElementById('successMsg');

            if(name.value.trim() === '') {
                nameError.style.display = 'block';
                isValid = false;
            } else {
                nameError.style.display = 'none';
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if(!emailRegex.test(email.value.trim())) {
                emailError.style.display = 'block';
                isValid = false;
            } else {
                emailError.style.display = 'none';
            }

            if(company.value.trim() === '') {
                companyError.style.display = 'block';
                isValid = false;
            } else {
                companyError.style.display = 'none';
            }

            if(message.value.trim() === '') {
                messageError.style.display = 'block';
                isValid = false;
            } else {
                messageError.style.display = 'none';
            }

            if(isValid) {
                successMsg.style.display = 'block';
                contactForm.reset();
                setTimeout(() => {
                    successMsg.style.display = 'none';
                }, 5000);
            }
        });

        document.getElementById('newsletterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Uspješno ste se pretplatili na naš newsletter!');
            this.reset();
        });

        document.getElementById('privacyPolicyLink').addEventListener('click', function(e) {
            e.preventDefault();
            alert('Politika privatnosti: Vaši podaci su zaštićeni u skladu s GDPR propisima i nikada se ne dijele s trećim stranama.');
        });
    </script>
</body>
</html>