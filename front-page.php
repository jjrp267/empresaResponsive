<?php
/* Template Name: Página de Inicio */
get_header(); ?>

<div class="text-center py-5">
  <h1 class="display-4">Bienvenido a <?php bloginfo('name'); ?></h1>
  <p class="lead">Este es un tema responsive con Bootstrap 5 creado por Javier.</p>
  <a href="#servicios" class="btn btn-primary mt-3">Ver más</a>
</div>

<section id="servicios" class="row text-center mt-5">
  <div class="col-md-4">
    <h3>Servicio 1</h3>
    <p>Descripción breve del servicio 1.</p>
  </div>
  <div class="col-md-4">
    <h3>Servicio 2</h3>
    <p>Descripción breve del servicio 2.</p>
  </div>
  <div class="col-md-4">
    <h3>Servicio 3</h3>
    <p>Descripción breve del servicio 3.</p>
  </div>
</section>

<?php get_footer(); ?>
