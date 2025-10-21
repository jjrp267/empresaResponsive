<?php get_header(); ?>

<?php
if (have_posts()):
  while (have_posts()): the_post(); ?>
    <article class="mb-5">
      <h2><?php the_title(); ?></h2>
      <?php the_content(); ?>
    </article>
  <?php endwhile;
else:
  echo '<p>No hay contenido disponible.</p>';
endif;
?>

<?php get_footer(); ?>
