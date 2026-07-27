<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php wp_title('&laquo;', true, 'right'); ?></title>
  <?php wp_head(); ?>
    
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;700&display=swap" rel="stylesheet">

  <?php $t=time(); ?>
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/style.css?v=<?php echo($t); ?>">

</head>

<body>
  <header class="sidebar">
    <a href="#home" class="logo" aria-label="LocInfinix home">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-locinfinix.png" alt="">
      <noscript><img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-locinfinix.png" alt="LocInfinix"></noscript>
    </a>

    <button class="menu-toggle" aria-label="Open menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
    
    <nav class="main-nav" aria-label="Primary navigation">
      <a href="#home">Home</a>
      <a href="#services">Services</a>
      <a href="#about">About</a>
      <a href="#portfolio">Portfolio</a>
      <a href="#team">Team</a>
      <a href="#skills">Skills</a>
      <a href="#millstones">Milestones</a>
      <a href="#contact">Contact</a>
    </nav>
  </header>

<main class="site">