<?php get_header(); ?>
<main>
  <section class="section">
    <div class="container">
      <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <div class="card card-lg" style="margin-bottom:1.5rem;">
          <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <?php the_excerpt(); ?>
        </div>
      <?php endwhile; endif; ?>
    </div>
  </section>
</main>
<?php get_footer(); ?>
