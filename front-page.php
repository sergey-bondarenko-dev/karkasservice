<?php get_header();

$schema = tb457_get_home_schema( tb457_get_theme_contacts() );
tb457_render_schema( $schema );

?>

    <main class="content">
		<?php the_content(); ?>
    </main>

<?php get_footer();
