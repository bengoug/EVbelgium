<footer class="footer">
  <div class="container">
    <p>© <?php echo date('Y'); ?> EV Belgique — Comparateur pédagogique de voitures électriques.</p>
  </div>
</footer>
<script>
const observer = new IntersectionObserver((entries)=>{entries.forEach(e=>{if(e.isIntersecting)e.target.classList.add('revealed');});},{threshold:.15});
document.querySelectorAll('.reveal-on-scroll').forEach(el=>observer.observe(el));
</script>
</body>
</html>