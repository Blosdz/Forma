<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class('bg-light-surface text-light-on-surface font-body antialiased'); ?>>
<?php wp_body_open(); ?>
<div class="min-h-screen flex flex-col bg-light-surface">
<?php
if (is_front_page()) {
    get_template_part('template-parts/hero');
    get_template_part('template-parts/drawer');
}
