</main>
<footer class="foot"><div class="wrap foot-in">
	<p class="motto"><?php echo esc_html( wort_motto() ); ?></p>
	<?php if ( wort_t( 'footer_text' ) ) : ?>
	<p><?php if ( wort_t( 'footer_url' ) ) : ?><a href="<?php echo esc_url( wort_t( 'footer_url' ) ); ?>"><?php echo esc_html( wort_t( 'footer_text' ) ); ?></a><?php else : ?><?php echo esc_html( wort_t( 'footer_text' ) ); ?><?php endif; ?></p>
	<?php endif; ?>
	<p class="foot-links"><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a> <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contacts</a> <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy policy</a> <a href="<?php echo esc_url( home_url( '/cookies/' ) ); ?>">Cookies</a></p>
	<p class="foot-copy">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_option( 'wor_legal_name', '' ) ?: 'Rhythm Passport Ltd' ); ?>. Mixes belong to their selectors and music to its artists. Rights questions go to the <a href="<?php echo esc_url( home_url( '/contact/#customs' ) ); ?>">Customs desk</a>.</p>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
