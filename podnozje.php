<?php
$dan = (int) date("N"); 
$sat = (int) date("G"); 

if ($dan >= 1 && $dan <= 5 && $sat >= 8 && $sat < 16) {
    $poruka = "Otvoreno - radimo do 16:00";
    $klasa = "status-otvoreno";
} elseif ($dan === 6 && $sat >= 9 && $sat < 13) {
    $poruka = "Otvoreno - radimo do 13:00";
    $klasa = "status-otvoreno";
} else {
    $poruka = "Zatvoreno";
    $klasa = "status-zatvoreno";
}
?>
<form action="https://formspree.io/f/xoejnoob" method="POST">
  <label for="newsletter-email">Prijava na newsletter</label>
  <input id="newsletter-email" type="email" name="email" required
         placeholder="bornazabic922@gmail.com">
  <button type="submit">Prijavi me</button>
</form>
<footer>
        <div class="footer-grid">
            <div class="footer-col">
                <h4>CyberGuard Solutions</h4>
                <p>Vodeća tvrtka za informacijsku sigurnost, reviziju sustava i rješavanje digitalnih incidenata.</p>
                <div class="social-icons">
                    <a href="https://linkedin.com" target="_blank" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="https://github.com" target="_blank" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
                    <a href="https://x.com" target="_blank" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Brzi Linkovi</h4>
                <a href="#home">Naslovna</a>
                <a href="#services">Usluge</a>
                <a href="#about">O nama</a>
                <a href="#news">Novosti</a>
                <a href="#contact">Kontakt</a>
            </div>
            <div class="footer-col">
                <h4>Pravno</h4>
                <a href="#" id="privacyPolicyLink">Politika privatnosti</a>
                <a href="#">Uvjeti korištenja</a>
                <a href="#">Kolačići (Cookies)</a>
            </div>
            <div class="footer-col">
                <h4>Newsletter</h4>
                <p>Prijavite se za primanje obavijesti o novim sigurnosnim prijetnjama.</p>
                <form class="newsletter-form" id="newsletterForm">
                    <input type="email" placeholder="Vaš email..." required>
                    <button type="submit"><i class="fa-solid fa-paper-plane"></i></button>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 CyberGuard Solutions. Sva prava pridržana.</p>
            <p>Dizajnirano za maksimalnu sigurnost i povjerenje.</p>
        </div>
        <div class="footer-col">
            <h4>Radno vrijeme</h4>
            <table class="radno-vrijeme-tablica">
                <tr>
                    <td>Pon – Pet</td>
                    <td>08:00 – 16:00</td>
                </tr>
                <tr>
                    <td>Subota</td>
                    <td>09:00 – 13:00</td>
                </tr>
                <tr>
                    <td>Nedjelja</td>
                    <td>Zatvoreno</td>
                </tr>
            </table>
            <p class="<?= $klasa ?>"><?= $poruka ?></p>
        </div>
    </footer>
