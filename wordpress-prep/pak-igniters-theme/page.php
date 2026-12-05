<?php
/**
 * Default Page Template
 *
 * @package PakIgniters
 */

get_header();
?>
<main id="mainContent" style="padding: 4rem 1rem;">
  <div class="container" style="max-width: 960px; margin: 0 auto;">
    <?php while ( have_posts() ) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <h1 class="section-title"><?php the_title(); ?></h1>
        <div class="entry-content" style="color: #334155; line-height: 1.8;">
          <?php the_content(); ?>
        </div>
      </article>
    <?php endwhile; ?>
  </div>
</main>
<?php
get_footer();