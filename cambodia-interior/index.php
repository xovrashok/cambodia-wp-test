<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cambodia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
      rel="stylesheet"
    />
	<?php wp_head(); ?>
  </head>
  <body>
    <header class="header">
      <div class="container flex-center">
        <div class="header__logo">
          Cambodia
          <span>
            interior
            <hr />
          </span>
        </div>

        <button class="burger" aria-label="Open menu">
          <span class="burger__line"></span>
          <span class="burger__line"></span>
          <span class="burger__line"></span>
        </button>
        <nav class="header__nav">
          <ul class="header__menu">
            <li class="is-active">
              <a href="#">Home page</a>
            </li>
            <li>
              <a href="#">About us</a>
            </li>
            <li>
              <a href="#">Services</a>
            </li>
            <li>
              <a href="#">Projects</a>
            </li>
            <li>
              <a href="#">Career</a>
            </li>
            <li>
              <a href="#">Blog</a>
            </li>
            <li>
              <a href="#">Contacts</a>
            </li>
          </ul>
        </nav>

        <div class="header__social">
          <a href="#">Instagram</a>
          <a href="#">Facebook</a>
          <a href="#">Pinterest</a>
        </div>
      </div>
    </header>
    <section class="hero" data-slide="1">
      <div class="hero__left"></div>
      <div class="hero__right"></div>

      <div class="hero__content flex-column">
        <div class="hero__titles flex-column">
          <h1 class="hero__title"><?php 
    $title = get_field('slider_title');
    echo $title ? esc_html($title) : 'Cambodia'; 
    ?></h1>
          <h2 class="hero__title hero__title--outline"><?php 
    $title = get_field('slider_title');
    echo $title ? esc_html($title) : 'Cambodia'; 
    ?></h2>
          <div class="hero__vertical-line"></div>
        </div>

        <p class="hero__bottom-title">Next project</p>
        <div class="hero__bottom flex-center">
          <div class="hero__lang flex-center">
            <div class="hero__line-lang"></div>
            <span>EN</span>
          </div>

          <div class="hero__slider-controls flex-center">
            <button>
              <img src="<?php echo get_template_directory_uri(); ?>/img/Vector.svg" alt="Arrow left" class="arrow-left" />
            </button>

            <span>01</span>
            <div class="hero__line-container flex-column">
              <div class="hero__line-slider flex-center"><hr /></div>
            </div>
            <span>02</span>
            <button id="next-btn">
              <img src="<?php echo get_template_directory_uri(); ?>/img/Vector.svg" alt="Arrow right" />
            </button>
          </div>

          <div class="hero__description flex-center">
            <span class="hero__num">01</span>
            <p>Minimalism in dark colors with oriental motifs...</p>
          </div>
        </div>

        <div class="discover-circle flex-center">
          <span class="flex-center">Discover more </span>
          <img src="<?php echo get_template_directory_uri(); ?>/img/Arrow.svg" alt="arrow" />
        </div>
      </div>
    </section>

	 <?php wp_footer(); ?>
  </body>
</html>
