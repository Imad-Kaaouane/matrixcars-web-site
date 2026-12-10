<?php
/* Template Name: Politique de confidentialité */
get_header();

$raw_email = trim((string) mc_get_setting('contact_email'));
?>

<section class="page-header">
    <div class="container">
        <?php get_template_part('template-parts/breadcrumbs', null, array(
            'items' => array(
                array('label' => mc_t('privacy')),
            ),
        )); ?>
        <span class="mc-eyebrow"><?php echo esc_html(mc_t('privacy_eyebrow')); ?></span>
        <h1><?php echo esc_html(mc_t('privacy')); ?></h1>
        <p class="mc-page-subtitle"><em><?php echo esc_html(mc_t('privacy_subtitle')); ?></em></p>
    </div>
</section>

<section class="mc-section mc-section--ivory">
    <div class="container">
        <article class="mc-legal-doc" data-reveal>
            <p class="mc-legal-intro">
                <?php echo esc_html(mc_t('privacy_intro')); ?>
            </p>

            <section class="mc-legal-section">
                <h2><?php echo esc_html(mc_t('privacy_h_data')); ?></h2>
                <p><?php echo esc_html(mc_t('privacy_p_data')); ?></p>
            </section>

            <section class="mc-legal-section">
                <h2><?php echo esc_html(mc_t('privacy_h_retention')); ?></h2>
                <p><?php echo esc_html(mc_t('privacy_p_retention')); ?></p>
            </section>

            <section class="mc-legal-section">
                <h2><?php echo esc_html(mc_t('privacy_h_third')); ?></h2>
                <p><?php echo esc_html(mc_t('privacy_p_third')); ?></p>
            </section>

            <section class="mc-legal-section">
                <h2><?php echo esc_html(mc_t('privacy_h_rights')); ?></h2>
                <p><?php echo esc_html(mc_t('privacy_p_rights')); ?></p>
                <p class="mc-legal-contact-line">
                    <?php if ($raw_email !== '' && is_email($raw_email)) : ?>
                        <a href="mailto:<?php echo esc_attr($raw_email); ?>" dir="ltr"><?php echo esc_html($raw_email); ?></a>
                    <?php else : ?>
                        <span class="mc-legal-placeholder"><?php echo esc_html(mc_t('privacy_email_placeholder')); ?></span>
                    <?php endif; ?>
                </p>
            </section>
        </article>
    </div>
</section>

<?php get_footer(); ?>
