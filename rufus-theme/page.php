<?php get_header(); the_post(); ?>

<main>
  <section class="page-header">
    <div class="container">
      <h1><?php the_title(); ?></h1>
    </div>
  </section>
  <section class="section">
    <div class="container">
      <div class="card card-lg">
        <?php the_content(); ?>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
