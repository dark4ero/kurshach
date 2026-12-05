<footer role="contentinfo">
  <div class="container">
    <div class="footer-content">
      <div class="footer-slogan">Сохраняю моменты, которые остаются навсегда</div>
      <div class="footer-slogan-sub">Профессиональная фотография для ваших самых важных событий · <?= e(setting('phone')) ?> · <?= e(setting('email')) ?></div>
      <div class="social-links">
        <a href="https://instagram.com/photoinfocus" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
        <a href="https://vk.com/photoinfocus" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="ВКонтакте"><i class="fab fa-vk" aria-hidden="true"></i></a>
        <a href="https://t.me/photoinfocus" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Telegram"><i class="fab fa-telegram" aria-hidden="true"></i></a>
        <a href="https://wa.me/79991234567" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
      </div>
    </div>
    <div class="copyright">
      <p>&copy; <?= date('Y') ?> Photo | In Focus. Все права защищены.</p>
      <p><?= e(setting('address')) ?></p>
    </div>
  </div>
</footer>
</div>
<script>
const tb = document.getElementById('themeToggle');
if (localStorage.getItem('theme') === 'dark') document.body.classList.add('dark-theme');
if (tb) tb.onclick = () => { document.body.classList.toggle('dark-theme'); localStorage.setItem('theme', document.body.classList.contains('dark-theme') ? 'dark' : 'light'); };
const mb = document.getElementById('mobileMenuBtn'), nm = document.getElementById('navMenu');
if (mb && nm) mb.onclick = () => { const o = nm.classList.toggle('active'); mb.setAttribute('aria-expanded', o); };
</script>
</body>
</html>
