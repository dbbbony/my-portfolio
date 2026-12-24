<?php
/**
 * Site footer.
 *
 * @package Portfolio_Dark
 */
?>
<footer class="site-footer">
	<div class="container">
		<div class="copy">&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</div>
		<div class="crafted">Crafted with precision and expertise</div>
	</div>
</footer>

<script>
(function () {
	var toggle = document.getElementById('nav-toggle');
	var mobile = document.getElementById('nav-mobile');
	if (toggle && mobile) {
		toggle.addEventListener('click', function () {
			var open = mobile.classList.toggle('open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		mobile.querySelectorAll('a').forEach(function (link) {
			link.addEventListener('click', function () {
				mobile.classList.remove('open');
				toggle.setAttribute('aria-expanded', 'false');
			});
		});
	}
})();
</script>

<?php wp_footer(); ?>
</body>
</html>
