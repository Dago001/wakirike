<?php
/**
 * Standard Page Template
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

get_header();
?>

<?php while (have_posts()) : the_post(); ?>
  <section class="page-hero">
    <div class="container">
      <span class="eyebrow" style="color:#8bf5b8;">Wakirike Development Coalition</span>
      <h1><?php the_title(); ?></h1>
      <?php if (has_excerpt()) : ?>
        <p><?php echo esc_html(get_the_excerpt()); ?></p>
      <?php endif; ?>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="prose">
        <?php the_content(); ?>
      </div>

      <?php if (is_page(['about', 'about-us'])) : ?>
        <?php
        $about_bios = function_exists('wdc_get_about_bios') ? wdc_get_about_bios() : [];
        if (!empty($about_bios)) :
            ?>
            <div style="margin-top:3.5rem; padding-top:3rem; border-top:1px solid var(--wdc-border);">
              <div class="section-header">
                <span class="eyebrow">Leadership &amp; People</span>
                <h2>Coalition Leadership &amp; Bios</h2>
                <p>Meet the trustees, executives, and community leaders driving Wakirike Development Coalition forward.</p>
              </div>
              <div class="card-grid-3">
                <?php foreach ($about_bios as $idx => $person) : ?>
                  <article class="card">
                    <?php if (!empty($person['photo'])) : ?>
                      <div class="card-media" style="aspect-ratio:4/3;">
                        <img src="<?php echo esc_url(wdc_fast_image_url($person['photo'], 'medium_large')); ?>" alt="<?php echo esc_attr($person['name']); ?>" style="object-position:top center;" decoding="async" loading="<?php echo $idx < 3 ? 'eager' : 'lazy'; ?>">
                        <?php if (!empty($person['role'])) : ?>
                          <span class="card-tag"><?php echo esc_html($person['role']); ?></span>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>
                    <div class="card-body">
                      <h3><?php echo esc_html($person['name']); ?></h3>
                      <?php if (!empty($person['role']) && empty($person['photo'])) : ?>
                        <span class="eyebrow" style="margin-bottom:0.5rem;"><?php echo esc_html($person['role']); ?></span>
                      <?php endif; ?>
                      <p style="white-space:pre-line;"><?php echo esc_html($person['bio']); ?></p>
                    </div>
                  </article>
                <?php endforeach; ?>
              </div>
            </div>
        <?php endif; ?>

        <?php
        $digital_bios = function_exists('wdc_get_digital_leaders_bios') ? wdc_get_digital_leaders_bios() : [];
        if (!empty($digital_bios)) :
            ?>
            <div style="margin-top:3.5rem; padding-top:3rem; border-top:1px solid var(--wdc-border);">
              <div class="section-header">
                <span class="eyebrow">Wakirike Digital</span>
                <h2>Wakirike Digital Leaders &amp; Bios</h2>
                <p>Meet the innovators and leaders powering Wakirike Online Radio, the Wakirike Language App, and the Wakirike Digital Platform.</p>
              </div>
              <div class="card-grid-3">
                <?php foreach ($digital_bios as $person) : ?>
                  <article class="card">
                    <?php if (!empty($person['photo'])) : ?>
                      <div class="card-media" style="aspect-ratio:4/3;">
                        <img src="<?php echo esc_url(wdc_fast_image_url($person['photo'], 'medium_large')); ?>" alt="<?php echo esc_attr($person['name']); ?>" style="object-position:top center;" decoding="async" loading="lazy">
                        <?php if (!empty($person['role'])) : ?>
                          <span class="card-tag"><?php echo esc_html($person['role']); ?></span>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>
                    <div class="card-body">
                      <h3><?php echo esc_html($person['name']); ?></h3>
                      <?php if (!empty($person['role']) && empty($person['photo'])) : ?>
                        <span class="eyebrow" style="margin-bottom:0.5rem;"><?php echo esc_html($person['role']); ?></span>
                      <?php endif; ?>
                      <p style="white-space:pre-line;"><?php echo esc_html($person['bio']); ?></p>
                    </div>
                  </article>
                <?php endforeach; ?>
              </div>
            </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </section>
<?php endwhile; ?>

<?php
get_footer();
