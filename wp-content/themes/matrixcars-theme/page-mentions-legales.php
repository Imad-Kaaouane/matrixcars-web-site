<?php
/* Template Name: Mentions légales */
get_header();

$lang      = mc_get_current_lang();
$raw_addr  = trim((string) mc_get_setting('address'));
$raw_email = trim((string) mc_get_setting('contact_email'));
$raw_phone = trim((string) mc_get_setting('contact_phone'));

if ($raw_addr !== '') {
    $addr_lower = function_exists('mb_strtolower') ? mb_strtolower($raw_addr, 'UTF-8') : strtolower($raw_addr);
    if ($lang === 'ar') {
        $formatted_address = (strpos($addr_lower, 'maroc') !== false || strpos($raw_addr, 'المغرب') !== false)
            ? $raw_addr . '.'
            : $raw_addr . ' – المغرب.';
    } else {
        if (strpos($addr_lower, 'maroc') !== false) {
            $formatted_address = $raw_addr . '.';
        } elseif (strpos($addr_lower, 'casablanca') !== false) {
            $formatted_address = $raw_addr . ' – Maroc.';
        } else {
            $formatted_address = $raw_addr . ', Casablanca – Maroc.';
        }
    }
} else {
    $formatted_address = mc_t('legal_address_placeholder');
}
?>

<section class="page-header">
    <div class="container">
        <?php get_template_part('template-parts/breadcrumbs', null, array(
            'items' => array(
                array('label' => mc_t('legal_notice')),
            ),
        )); ?>
        <span class="mc-eyebrow"><?php echo esc_html(mc_t('legal_eyebrow')); ?></span>
        <h1><?php echo esc_html(mc_t('legal_notice')); ?></h1>
        <p class="mc-page-subtitle"><em><?php echo esc_html(mc_t('legal_subtitle')); ?></em></p>
    </div>
</section>

<section class="mc-section mc-section--ivory">
    <div class="container">
        <article class="mc-legal-doc" data-reveal>
            <section class="mc-legal-section mc-legal-section--first">
                <h2><?php echo esc_html(mc_t('legal_h_publisher')); ?></h2>
                <p>
                    <?php echo wp_kses(mc_t('legal_p_publisher'), array('strong' => array())); ?>
                </p>
                <div class="mc-legal-meta">
                    <p>
                        <?php echo esc_html(mc_t('legal_label_address')); ?> <?php echo esc_html($formatted_address); ?>
                    </p>
                    <p>
                        <?php echo esc_html(mc_t('legal_label_email')); ?>
                        <?php if ($raw_email !== '' && is_email($raw_email)) : ?>
                            <a href="mailto:<?php echo esc_attr($raw_email); ?>" dir="ltr"><?php echo esc_html($raw_email); ?></a>
                        <?php else : ?>
                            <span class="mc-legal-placeholder"><?php echo esc_html(mc_t('legal_email_placeholder')); ?></span>
                        <?php endif; ?>
                    </p>
                    <p>
                        <?php echo esc_html(mc_t('legal_label_phone')); ?>
                        <?php if ($raw_phone !== '') : ?>
                            <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $raw_phone)); ?>" dir="ltr"><?php echo esc_html($raw_phone); ?></a>
                        <?php else : ?>
                            <span class="mc-legal-placeholder"><?php echo esc_html(mc_t('legal_phone_placeholder')); ?></span>
                        <?php endif; ?>
                    </p>
                </div>
            </section>

            <section class="mc-legal-section">
                <h2><?php echo esc_html(mc_t('legal_h_vehicles')); ?></h2>
                <p><?php echo esc_html(mc_t('legal_p_vehicles')); ?></p>
            </section>

            <section class="mc-legal-section">
                <h2><?php echo esc_html(mc_t('legal_h_ip')); ?></h2>
                <p><?php echo esc_html(mc_t('legal_p_ip_1')); ?></p>
                <p><?php echo esc_html(mc_t('legal_p_ip_2')); ?></p>
            </section>

            <section class="mc-legal-section">
                <h2><?php echo esc_html(mc_t('legal_h_law')); ?></h2>
                <p><?php echo esc_html(mc_t('legal_p_law')); ?></p>
            </section>
        </article>
    </div>
</section>

<?php get_footer(); ?>
