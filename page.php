<?php get_header(); ?>

    <main class="content page">
        <div class="page__header">
            <h1 class="page__title container">
				<?php the_title(); ?>
            </h1>
        </div>
        <div class="page__inner container">
            <div class="page__body">
				<?php the_content(); ?>
            </div>
        </div>
    </main>

<?php get_footer();
