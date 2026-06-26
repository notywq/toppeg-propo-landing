<?php
/**
 * Template Name: Top Peg Class Promo
 * Template Post Type: page
 *
 * Upload this file to the active theme or child theme root. If the WordPress
 * page slug is "class-promo", the filename page-class-promo.php also lets
 * WordPress pick it automatically.
 */

if (!defined('ABSPATH')) {
    exit;
}

$toppeg_assets = trailingslashit(get_stylesheet_directory_uri()) . 'assets/';
$toppeg_cf7_form_title = 'Top Peg Class Promo Registration';

function toppeg_class_promo_asset($filename) {
    global $toppeg_assets;

    return esc_url($toppeg_assets . str_replace('%2F', '/', rawurlencode($filename)));
}

function toppeg_class_promo_cf7_shortcode() {
    global $toppeg_cf7_form_title;

    if (!shortcode_exists('contact-form-7')) {
        return '';
    }

    $forms = get_posts(array(
        'post_type' => 'wpcf7_contact_form',
        'post_status' => 'publish',
        'numberposts' => -1,
        'fields' => 'all',
    ));

    foreach ($forms as $form) {
        if ($form->post_title === $toppeg_cf7_form_title) {
            return do_shortcode(sprintf(
                '[contact-form-7 id="%d" title="%s"]',
                absint($form->ID),
                esc_attr($form->post_title)
            ));
        }
    }

    return '';
}

function toppeg_class_promo_cf7_fallback() {
    global $toppeg_cf7_form_title;

    if (!current_user_can('manage_options')) {
        return '<p class="toppeg-form-setup">Registration form is being configured.</p>';
    }

    return sprintf(
        '<div class="toppeg-form-setup"><p><strong>Contact Form 7 setup needed.</strong></p><p>Create a Contact Form 7 form titled <code>%s</code>, then paste this form body:</p><pre>%s</pre></div>',
        esc_html($toppeg_cf7_form_title),
        esc_html('[text* first-name placeholder "First Name"]
[text* last-name placeholder "Last Name"]
[email* email-address placeholder "Email Address"]
[tel* mobile-number placeholder "Mobile Number"]

[submit "Register for Free"]')
    );
}
?><!doctype html>
<html <?php language_attributes(); ?>>
  <head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo esc_html(get_the_title() ?: 'Top Peg Institute | Free Live Webinar'); ?></title>
    <?php wp_head(); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@300;500;600&display=swap"
      rel="stylesheet"
    />
    <style id="toppeg-class-promo-css">
      :root {
        --blue: #064caf;
        --blue-dark: #003b93;
        --orange: #ff3e1d;
        --gold: #f2b11b;
        --ink: #050505;
        --muted: #5b5b5b;
        --line: #0d55b8;
        --panel: #ffffff;
        --scene-scale: 1.18;
        --scene-width: calc(100vh * 16 / 9 * var(--scene-scale));
        --scene-height: calc(100vh * var(--scene-scale));
      }

      html {
        height: 100% !important;
        margin: 0 !important;
        background: var(--blue) !important;
      }

      body.toppeg-class-promo-template {
        height: 100vh !important;
        margin: 0 !important;
        padding: 0 !important;
        font-family: "Poppins", Arial, sans-serif !important;
        color: var(--ink) !important;
        background: var(--panel) !important;
        overflow: hidden !important;
      }

      body.toppeg-class-promo-template #wpadminbar {
        position: fixed;
      }

      #toppeg-class-promo,
      #toppeg-class-promo *,
      #toppeg-class-promo *::before,
      #toppeg-class-promo *::after,
      .toppeg-footer-ribbon,
      .toppeg-footer-ribbon *,
      .toppeg-footer-ribbon *::before,
      .toppeg-footer-ribbon *::after {
        box-sizing: border-box;
      }

      #toppeg-class-promo img,
      .toppeg-footer-ribbon img {
        display: block;
        max-width: 100%;
        height: auto;
      }

      #toppeg-class-promo {
        position: relative;
        display: grid;
        grid-template-columns: minmax(360px, 41.2vw) minmax(520px, 1fr);
        height: 100vh;
        min-height: 0;
        overflow: hidden;
        isolation: isolate;
      }

      #toppeg-class-promo .info-panel {
        position: relative;
        z-index: 3;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        gap: clamp(6px, 0.8vh, 10px);
        padding: clamp(16px, 2.1vh, 24px) clamp(32px, 4.35vw, 84px) 92px;
        background:
          linear-gradient(90deg, #fff 0 94%, rgba(255, 255, 255, 0.76) 94% 96%, rgba(16, 84, 174, 0.48) 96% 100%),
          #fff;
        box-shadow: 26px 0 0 rgba(10, 76, 173, 0.54);
      }

      #toppeg-class-promo .brand-logo {
        width: min(360px, 78%);
        height: 76px;
        margin-bottom: clamp(2px, 0.45vh, 5px);
        background-image: url("<?php echo toppeg_class_promo_asset('3 - TP Logo.png'); ?>");
        background-repeat: no-repeat;
        background-size: 1382px 778px;
        background-position: -65px -29px;
      }

      #toppeg-class-promo .webinar-badge {
        display: inline-flex;
        align-items: center;
        align-self: flex-start;
        gap: 14px;
        min-height: 46px;
        padding: 6px 20px 6px 14px;
        border: 3px solid #68dbff;
        border-radius: 9px;
        color: #fff;
        background: linear-gradient(180deg, #22c7ff 0%, #086fcf 58%, #0052a8 100%);
        box-shadow: inset 0 -4px 0 rgba(0, 34, 105, 0.24), 0 4px 8px rgba(0, 67, 142, 0.32);
        font-size: clamp(18px, 1.36vw, 26px);
        font-weight: 600;
        line-height: 1;
      }

      #toppeg-class-promo .play-icon {
        width: 35px;
        aspect-ratio: 1;
        border-radius: 50%;
        background: #fff;
        position: relative;
        flex: 0 0 auto;
      }

      #toppeg-class-promo .play-icon::after {
        content: "";
        position: absolute;
        left: 14px;
        top: 9px;
        width: 0;
        height: 0;
        border-top: 8px solid transparent;
        border-bottom: 8px solid transparent;
        border-left: 12px solid #159ee9;
      }

      #toppeg-class-promo .hero-title {
        margin: 0;
        padding-bottom: clamp(5px, 0.65vh, 8px);
        border-bottom: 4px solid var(--line);
        font-family: "Bebas Neue", Impact, sans-serif;
        line-height: 0.95;
        letter-spacing: 0;
        text-transform: uppercase;
      }

      #toppeg-class-promo .hero-title span,
      #toppeg-class-promo .hero-title strong,
      #toppeg-class-promo .hero-title em {
        display: block;
        font-style: normal;
      }

      #toppeg-class-promo .hero-title span {
        font-size: clamp(31px, 2.65vw, 51px);
        font-weight: 700;
        color: #050505;
      }

      #toppeg-class-promo .hero-title strong,
      #toppeg-class-promo .hero-title em {
        font-size: clamp(56px, 5vw, 96px);
        font-weight: 700;
      }

      #toppeg-class-promo .hero-title strong {
        color: var(--orange);
      }

      #toppeg-class-promo .hero-title em {
        color: #064fb3;
      }

      #toppeg-class-promo .hero-copy {
        max-width: 720px;
        margin: 0;
        font-size: clamp(16px, 1.05vw, 21px);
        font-weight: 500;
        line-height: 1.22;
      }

      #toppeg-class-promo .course-list {
        display: grid;
        gap: clamp(3px, 0.5vh, 6px);
        margin: 0;
        padding: 0;
        list-style: none;
      }

      #toppeg-class-promo .course-list li {
        display: grid;
        grid-template-columns: 56px 1fr;
        align-items: center;
        gap: clamp(10px, 1.2vw, 20px);
        min-height: 39px;
        color: #090909;
        font-size: clamp(17px, 1.14vw, 23px);
        font-weight: 500;
        line-height: 1.1;
      }

      #toppeg-class-promo .course-list img {
        width: 54px;
        height: 48px;
        max-width: none;
        object-fit: none;
        justify-self: center;
      }

      #toppeg-class-promo .course-list li:nth-child(1) img { object-position: -84px -668px; }
      #toppeg-class-promo .course-list li:nth-child(2) img { object-position: -82px -740px; }
      #toppeg-class-promo .course-list li:nth-child(3) img { object-position: -82px -818px; }
      #toppeg-class-promo .course-list li:nth-child(4) img { object-position: -84px -890px; }

      #toppeg-class-promo .media-panel {
        position: relative;
        height: 100%;
        min-height: 0;
        overflow: hidden;
        background: #06142a;
      }

      #toppeg-class-promo .media-bg {
        position: absolute;
        top: 0;
        right: -8%;
        width: 122%;
        height: 100%;
        max-width: none;
        object-fit: cover;
        object-position: right center;
        opacity: 0.58;
        z-index: -4;
      }

      #toppeg-class-promo .media-panel::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(5, 73, 172, 0.45), rgba(0, 0, 0, 0) 28%);
        z-index: -3;
      }

      #toppeg-class-promo .sample-grid {
        position: absolute;
        inset: 0;
        display: block;
        width: auto;
        height: 100%;
        pointer-events: none;
        z-index: 0;
      }

      #toppeg-class-promo .sample-grid img,
      #toppeg-class-promo .logo-orbit img,
      #toppeg-class-promo .student {
        position: absolute;
        top: 0;
        right: 0;
        width: var(--scene-width);
        height: var(--scene-height);
        max-width: none;
        object-fit: fill;
      }

      #toppeg-class-promo .logo-orbit {
        position: absolute;
        inset: 0;
        display: block;
        width: auto;
        height: 100%;
        overflow: visible;
        border-radius: 0;
        pointer-events: none;
        z-index: 1;
      }

      #toppeg-class-promo .logo-orbit img {
        opacity: 0.68;
      }

      #toppeg-class-promo .student {
        z-index: 2;
      }

      #toppeg-class-promo .cta-form {
        position: absolute;
        right: clamp(18px, 2.4vw, 46px);
        bottom: clamp(16px, 2.2vh, 26px);
        z-index: 6;
        width: min(24.8vw, 476px);
        min-width: 318px;
        overflow: hidden;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 9px 24px rgba(0, 0, 0, 0.28);
      }

      #toppeg-class-promo .cta-form h2 {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 34px;
        margin: 0 0 5px;
        padding: 5px 9px;
        color: #fff;
        background: var(--blue);
        font-size: clamp(15px, 0.98vw, 19px);
        font-weight: 600;
        line-height: 1;
        text-align: center;
        text-transform: uppercase;
      }

      #toppeg-class-promo .cta-form h2 strong {
        color: var(--orange);
      }

      #toppeg-class-promo .group-icon {
        width: 38px;
        height: 38px;
        max-width: none;
        flex: 0 0 auto;
        object-fit: none;
        object-position: -1304px -720px;
      }

      #toppeg-class-promo .cta-form .wpcf7 {
        padding: 0 16px 4px;
      }

      #toppeg-class-promo .cta-form .wpcf7 form,
      #toppeg-class-promo .cta-form .wpcf7 p {
        margin: 0;
      }

      #toppeg-class-promo .cta-form .wpcf7-form-control-wrap {
        display: block;
        position: relative;
        margin: 3px 0;
      }

      #toppeg-class-promo .cta-form .wpcf7-form-control-wrap::before {
        content: "";
        position: absolute;
        left: 10px;
        top: 50%;
        width: 24px;
        height: 24px;
        transform: translateY(-50%);
        background-repeat: no-repeat;
        background-image: url("<?php echo toppeg_class_promo_asset('CTA - 14 FName Icon.png'); ?>");
        background-size: auto;
        background-position: -1294px -786px;
        pointer-events: none;
      }

      #toppeg-class-promo .cta-form .wpcf7-form-control-wrap[data-name="last-name"]::before {
        background-image: url("<?php echo toppeg_class_promo_asset('CTA - 15 SName Icon.png'); ?>");
        background-position: -1294px -832px;
      }

      #toppeg-class-promo .cta-form .wpcf7-form-control-wrap[data-name="email-address"]::before {
        background-image: url("<?php echo toppeg_class_promo_asset('CTA - 16 Email Icon.png'); ?>");
        background-position: -1294px -880px;
      }

      #toppeg-class-promo .cta-form .wpcf7-form-control-wrap[data-name="mobile-number"]::before {
        background-image: url("<?php echo toppeg_class_promo_asset('CTA - 17 Mobile Icon.png'); ?>");
        background-position: -1295px -926px;
      }

      #toppeg-class-promo .cta-form label {
        display: grid;
        grid-template-columns: 42px 1fr;
        align-items: center;
        height: 30px;
        margin: 3px 16px;
        border: 1px solid #777;
        border-radius: 7px;
        background: #fff;
      }

      #toppeg-class-promo .field-icon {
        width: 30px;
        height: 28px;
        max-width: none;
        justify-self: center;
        object-fit: none;
      }

      #toppeg-class-promo .cta-form label:nth-of-type(1) .field-icon { object-position: -1294px -786px; }
      #toppeg-class-promo .cta-form label:nth-of-type(2) .field-icon { object-position: -1294px -832px; }
      #toppeg-class-promo .cta-form label:nth-of-type(3) .field-icon { object-position: -1294px -880px; }
      #toppeg-class-promo .cta-form label:nth-of-type(4) .field-icon { object-position: -1295px -926px; }

      #toppeg-class-promo .cta-form input,
      #toppeg-class-promo .cta-form .wpcf7 input[type="text"],
      #toppeg-class-promo .cta-form .wpcf7 input[type="email"],
      #toppeg-class-promo .cta-form .wpcf7 input[type="tel"] {
        width: 100%;
        min-width: 0;
        height: 30px;
        border: 1px solid #777;
        border-radius: 7px;
        outline: 0;
        color: #202020;
        background: #fff;
        padding: 0 10px 0 42px;
        font: 300 clamp(12px, 0.68vw, 15px) / 1 "Poppins", Arial, sans-serif;
      }

      #toppeg-class-promo .cta-form input::placeholder,
      #toppeg-class-promo .cta-form .wpcf7 input::placeholder {
        color: #6b6b6b;
        opacity: 1;
      }

      #toppeg-class-promo .cta-form button,
      #toppeg-class-promo .cta-form .wpcf7 input[type="submit"] {
        display: grid;
        width: calc(100% - 32px);
        min-height: 31px;
        margin: 4px 16px 4px;
        border: 0;
        border-radius: 8px;
        color: #fff;
        background: var(--orange);
        box-shadow: inset 0 -5px 0 rgba(147, 45, 0, 0.18);
        cursor: pointer;
        font: 500 clamp(13px, 0.78vw, 16px) / 1 "Poppins", Arial, sans-serif;
        text-transform: uppercase;
      }

      #toppeg-class-promo .cta-form .wpcf7 input[type="submit"] {
        display: block;
        width: 100%;
        margin: 4px 0;
        padding: 0 16px;
      }

      #toppeg-class-promo .cta-form button:focus-visible,
      #toppeg-class-promo .cta-form input:focus-visible,
      #toppeg-class-promo .cta-form .wpcf7 input:focus-visible {
        outline: 3px solid #f2b11b;
        outline-offset: 2px;
      }

      #toppeg-class-promo .cta-form button:disabled {
        cursor: wait;
        opacity: 0.78;
      }

      #toppeg-class-promo .arrow {
        display: grid;
        place-items: center;
        width: 23px;
        aspect-ratio: 1;
        justify-self: center;
        border-radius: 50%;
        color: var(--orange);
        background: #fff;
        font-size: 22px;
        line-height: 1;
      }

      #toppeg-class-promo .arrow::before {
        content: "";
        width: 0;
        height: 0;
        border-top: 5px solid transparent;
        border-bottom: 5px solid transparent;
        border-left: 8px solid var(--orange);
        transform: translateX(2px);
      }

      #toppeg-class-promo .seat-note {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        margin: 0 14px 4px;
        color: #1d1d1d;
        font-size: clamp(11px, 0.68vw, 14px);
        font-weight: 500;
        line-height: 1.1;
      }

      #toppeg-class-promo .seat-note img {
        width: 22px;
        height: 24px;
        max-width: none;
        flex: 0 0 auto;
        object-fit: none;
        object-position: -1426px -1018px;
      }

      #toppeg-class-promo .form-status {
        min-height: 12px;
        margin: 0 16px 4px;
        color: var(--blue-dark);
        font-size: 10px;
        font-weight: 500;
        text-align: center;
      }

      #toppeg-class-promo .cta-form .wpcf7-spinner {
        position: absolute;
        right: 18px;
        bottom: 42px;
        margin: 0;
      }

      #toppeg-class-promo .cta-form .wpcf7-not-valid-tip,
      #toppeg-class-promo .cta-form .wpcf7-response-output {
        margin: 3px 0 0;
        border: 0;
        padding: 0;
        color: var(--blue-dark);
        font-size: 10px;
        line-height: 1.2;
        text-align: center;
      }

      #toppeg-class-promo .toppeg-form-setup {
        margin: 8px 16px;
        color: #1d1d1d;
        font-size: 12px;
        line-height: 1.35;
      }

      #toppeg-class-promo .toppeg-form-setup pre {
        max-height: 150px;
        overflow: auto;
        margin: 6px 0 0;
        padding: 8px;
        background: #f3f3f3;
        white-space: pre-wrap;
      }

      .toppeg-footer-ribbon {
        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 4;
        display: flex;
        align-items: center;
        gap: clamp(14px, 1.4vw, 20px);
        height: clamp(58px, 7.2vh, 78px);
        padding: 10px clamp(36px, 2.6vw, 50px);
        color: #fff;
        background: var(--blue);
      }

      .toppeg-footer-ribbon img {
        width: 92px;
        height: 62px;
        max-width: none;
        object-fit: none;
        object-position: -44px -996px;
      }

      .toppeg-footer-ribbon p {
        margin: 0;
        font-family: "Bebas Neue", Impact, sans-serif;
        font-size: clamp(34px, 3vw, 58px);
        font-weight: 400;
        line-height: 1;
        letter-spacing: 0;
        text-transform: uppercase;
      }

      @media (max-width: 1180px) {
        body.toppeg-class-promo-template {
          height: auto !important;
          overflow: auto !important;
        }

        #toppeg-class-promo {
          grid-template-columns: 1fr;
          height: auto;
          min-height: auto;
        }

        #toppeg-class-promo .info-panel {
          min-height: auto;
          box-shadow: none;
          background: #fff;
        }

        #toppeg-class-promo .media-panel {
          min-height: 720px;
        }

        #toppeg-class-promo .cta-form {
          width: min(560px, calc(100% - 36px));
          min-width: 0;
        }
      }

      @media (max-width: 700px) {
        #toppeg-class-promo .info-panel {
          padding: 26px 20px 34px;
          gap: 16px;
        }

        #toppeg-class-promo .brand-logo {
          width: min(330px, 100%);
        }

        #toppeg-class-promo .webinar-badge {
          min-height: 50px;
          padding-right: 18px;
          font-size: 19px;
        }

        #toppeg-class-promo .play-icon {
          width: 34px;
        }

        #toppeg-class-promo .play-icon::after {
          left: 13px;
          top: 9px;
          border-top-width: 8px;
          border-bottom-width: 8px;
          border-left-width: 12px;
        }

        #toppeg-class-promo .hero-title span {
          font-size: 40px;
        }

        #toppeg-class-promo .hero-title strong,
        #toppeg-class-promo .hero-title em {
          font-size: 68px;
        }

        #toppeg-class-promo .course-list li {
          grid-template-columns: 48px 1fr;
          font-size: 20px;
        }

        #toppeg-class-promo .course-list img {
          width: 44px;
        }

        #toppeg-class-promo .media-panel {
          min-height: 680px;
        }

        #toppeg-class-promo .cta-form {
          right: 14px;
          bottom: 18px;
          width: calc(100% - 28px);
        }

        .toppeg-footer-ribbon {
          min-height: 72px;
          padding-inline: 20px;
        }

        .toppeg-footer-ribbon p {
          font-size: 32px;
        }
      }
    </style>
  </head>
  <body <?php body_class('toppeg-class-promo-template'); ?>>
    <?php wp_body_open(); ?>

    <main id="toppeg-class-promo" aria-label="Top Peg class promo landing page">
      <section class="info-panel" aria-labelledby="toppeg-page-title">
        <div
          class="brand-logo"
          role="img"
          aria-label="Top Peg Institute of Animation and Design"
        ></div>

        <div class="webinar-badge">
          <span class="play-icon" aria-hidden="true"></span>
          <span>Free Live Webinar</span>
        </div>

        <h1 id="toppeg-page-title" class="hero-title">
          <span>Discover the World of</span>
          <strong>Commercial</strong>
          <em>Media Arts</em>
        </h1>

        <p class="hero-copy">
          Training Future Creative Professionals Through Industry-Based
          Education and Production Experience.
        </p>

        <ul class="course-list" aria-label="Courses">
          <li>
            <img src="<?php echo toppeg_class_promo_asset('8 - 2D Icon.png'); ?>" alt="" />
            <span>2D Animation</span>
          </li>
          <li>
            <img src="<?php echo toppeg_class_promo_asset('9 - 3D Icon.png'); ?>" alt="" />
            <span>3D Animation</span>
          </li>
          <li>
            <img src="<?php echo toppeg_class_promo_asset('11 - VGD Icon.png'); ?>" alt="" />
            <span>Visual Graphics and Design</span>
          </li>
          <li>
            <img src="<?php echo toppeg_class_promo_asset('10 - Game Icon.png'); ?>" alt="" />
            <span>Game Art and Development</span>
          </li>
        </ul>
      </section>

      <section class="media-panel" aria-label="Student media arts showcase">
        <img class="media-bg" src="<?php echo toppeg_class_promo_asset('2 - BG Image.png'); ?>" alt="" />

        <div class="sample-grid" aria-hidden="true">
          <img src="<?php echo toppeg_class_promo_asset('18 - Game Sample.png'); ?>" alt="" />
          <img src="<?php echo toppeg_class_promo_asset('14 - 2D Anim Sample.png'); ?>" alt="" />
          <img src="<?php echo toppeg_class_promo_asset('16 - Motion Graphics Sample.png'); ?>" alt="" />
        </div>

        <div class="logo-orbit" aria-hidden="true">
          <img src="<?php echo toppeg_class_promo_asset('15 - Logo.png'); ?>" alt="" />
        </div>

        <img
          class="student"
          src="<?php echo toppeg_class_promo_asset('17 - Student.png'); ?>"
          alt="Top Peg student drawing on a digital pen display"
        />

        <div class="cta-form" id="lead-form">
          <h2>
            <img class="group-icon" src="<?php echo toppeg_class_promo_asset('CTA - 19 Group Icon.png'); ?>" alt="" />
            Reserve Your <strong>Webinar Seat</strong>
          </h2>

          <?php
          $toppeg_cf7_markup = toppeg_class_promo_cf7_shortcode();
          echo $toppeg_cf7_markup ? $toppeg_cf7_markup : toppeg_class_promo_cf7_fallback(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
          ?>

          <p class="seat-note">
            <img src="<?php echo toppeg_class_promo_asset('CTA - 20 Limited Icon.png'); ?>" alt="" />
            Limited Seats Available
          </p>
        </div>
      </section>
    </main>

    <footer class="toppeg-footer-ribbon">
      <img src="<?php echo toppeg_class_promo_asset('21 - Footing Icon.png'); ?>" alt="" />
      <p>Your Creative Journey Starts Here!</p>
    </footer>

    <?php wp_footer(); ?>
  </body>
</html>
