<?php
if (!defined('ABSPATH')) {
    exit;
}

// ============================================
// THEME SETUP
// ============================================
function mc_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('custom-logo', array(
        'height'      => 80,
        'width'       => 260,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('responsive-embeds');

    add_image_size('mc_vehicle_card', 640, 400, true);
    add_image_size('mc_vehicle_large', 1280, 800, true);
    add_image_size('mc_vehicle_thumb', 200, 200, true);

    register_nav_menus(array(
        'primary' => __('Navigation principale', 'matrixcars'),
        'footer'  => __('Navigation pied de page', 'matrixcars'),
    ));
}
add_action('after_setup_theme', 'mc_theme_setup');

// ============================================
// LANGUAGE & SETTINGS HELPERS
// ============================================
if (!function_exists('mc_get_current_lang')) {
    function mc_get_current_lang() {
        $lang = isset($_COOKIE['mc_lang']) ? sanitize_text_field($_COOKIE['mc_lang']) : '';
        if (!in_array($lang, array('fr', 'ar'), true)) {
            $default = mc_get_setting('default_lang', 'fr');
            return in_array($default, array('fr', 'ar'), true) ? $default : 'fr';
        }
        return $lang;
    }
}

if (!function_exists('mc_get_setting')) {
    function mc_get_setting($key, $default = '') {
        $options = get_option('mc_settings', array());
        return isset($options[$key]) && $options[$key] !== '' ? $options[$key] : $default;
    }
}

function mc_format_whatsapp_number($number) {
    $digits = preg_replace('/[^0-9]/', '', (string) $number);
    if ($digits === '') {
        return '';
    }
    // Convert local Moroccan 05/06/07 numbers to international 212 format for wa.me links
    if (strlen($digits) === 10 && $digits[0] === '0') {
        $digits = '212' . substr($digits, 1);
    }
    return $digits;
}

function mc_get_whatsapp_url($message = '') {
    $raw = mc_get_setting('whatsapp');
    $number = mc_format_whatsapp_number($raw);
    if (!$number) {
        return '';
    }
    $url = 'https://wa.me/' . $number;
    if ($message !== '') {
        $url .= '?text=' . rawurlencode($message);
    }
    return $url;
}

function mc_get_page_url($template, $fallback_slug) {
    $pages = get_pages(array(
        'meta_key'   => '_wp_page_template',
        'meta_value' => $template,
        'number'     => 1,
    ));
    if (!empty($pages)) {
        return get_permalink($pages[0]->ID);
    }
    $by_path = get_page_by_path(ltrim($fallback_slug, '/'));
    if ($by_path && $by_path->post_status === 'publish') {
        return get_permalink($by_path->ID);
    }
    return home_url('/' . ltrim($fallback_slug, '/') . '/');
}

// ============================================
// FORMATTING & VEHICLE HELPERS
// ============================================
if (!function_exists('mc_format_number')) {
    function mc_format_number($num) {
        if ($num === '' || $num === null) {
            return '';
        }
        if (is_string($num)) {
            $num = str_replace(array(' ', "\xC2\xA0", "\xE2\x80\xAF"), '', trim($num));
            if ($num === '') {
                return '';
            }
            $num = str_replace(',', '.', $num);
        }
        $formatted = number_format((float) $num, 0, ',', ' ');
        // Use non-breaking space (BiDi class CS) so thousands groups stay bound in RTL & never wrap
        return str_replace(' ', "\xC2\xA0", $formatted);
    }
}

if (!function_exists('mc_format_quantity_html')) {
    function mc_format_quantity_html($num, $unit = '') {
        $formatted = mc_format_number($num);
        if ($formatted === '') {
            return '';
        }
        $html = '<bdi dir="ltr" class="mc-num">' . esc_html($formatted) . '</bdi>';
        if ($unit !== '') {
            $html .= ' <span class="mc-unit">' . esc_html($unit) . '</span>';
        }
        return $html;
    }
}

if (!function_exists('mc_vehicle_price')) {
    function mc_vehicle_price($post_id) {
        $price = get_post_meta($post_id, '_mc_price', true);
        if ($price === '' || $price === null || (float) $price <= 0) {
            return '';
        }
        return mc_format_number($price) . ' ' . mc_t('dh');
    }
}

if (!function_exists('mc_vehicle_price_html')) {
    function mc_vehicle_price_html($post_id) {
        $price = get_post_meta($post_id, '_mc_price', true);
        if ($price === '' || $price === null || (float) $price <= 0) {
            return '';
        }
        return mc_format_quantity_html($price, mc_t('dh'));
    }
}

if (!function_exists('mc_vehicle_status_label')) {
    function mc_vehicle_status_label($status) {
        $labels = array(
            'available' => array('fr' => 'Disponible', 'ar' => 'متاحة'),
            'reserved'  => array('fr' => 'Réservée', 'ar' => 'محجوزة'),
            'sold'      => array('fr' => 'Vendue', 'ar' => 'مباعة'),
        );
        $lang = mc_get_current_lang();
        return isset($labels[$status][$lang]) ? $labels[$status][$lang] : $status;
    }
}

function mc_get_term_name($post_id, $taxonomy) {
    $terms = get_the_terms($post_id, $taxonomy);
    if (is_wp_error($terms) || empty($terms)) {
        return '';
    }
    return $terms[0]->name;
}

function mc_get_vehicle_specs($post_id) {
    return array(
        'brand'        => mc_get_term_name($post_id, 'mc_brand'),
        'model'        => mc_get_term_name($post_id, 'mc_model'),
        'version'      => get_post_meta($post_id, '_mc_version', true),
        'year'         => get_post_meta($post_id, '_mc_year', true),
        'mileage'      => get_post_meta($post_id, '_mc_mileage', true),
        'fuel'         => mc_get_term_name($post_id, 'mc_fuel_type'),
        'transmission' => mc_get_term_name($post_id, 'mc_transmission'),
        'body_type'    => mc_get_term_name($post_id, 'mc_body_type'),
        'city'         => mc_get_term_name($post_id, 'mc_city'),
        'color'        => get_post_meta($post_id, '_mc_color', true),
        'engine'       => get_post_meta($post_id, '_mc_engine', true),
        'power'        => get_post_meta($post_id, '_mc_power', true),
        'doors'        => get_post_meta($post_id, '_mc_doors', true),
        'price'        => get_post_meta($post_id, '_mc_price', true),
        'status'       => get_post_meta($post_id, '_mc_status', true) ?: 'available',
    );
}

function mc_get_vehicle_gallery_ids($post_id) {
    $gallery_ids = array();
    $thumb_id = get_post_thumbnail_id($post_id);
    if ($thumb_id) {
        $gallery_ids[] = (int) $thumb_id;
    }
    $gallery_meta = get_post_meta($post_id, '_mc_gallery', true);
    if ($gallery_meta) {
        $extra = array_filter(array_map('intval', explode(',', $gallery_meta)));
        $gallery_ids = array_merge($gallery_ids, $extra);
    }
    return array_values(array_unique($gallery_ids));
}

// ============================================
// TRANSLATION DICTIONARY mc_t()
// ============================================
if (!function_exists('mc_t')) {
    function mc_t($key) {
        $strings = array(
            // Navigation & Global
            'home' => array('fr' => 'Accueil', 'ar' => 'الرئيسية'),
            'buy_car' => array('fr' => 'Catalogue', 'ar' => 'السيارات'),
            'sell_car' => array('fr' => 'Vendre votre voiture', 'ar' => 'بيع سيارتك'),
            'expertise' => array('fr' => 'Expertise 130 pts', 'ar' => 'فحص 130 نقطة'),
            'about' => array('fr' => 'À propos', 'ar' => 'من نحن'),
            'contact' => array('fr' => 'Contact', 'ar' => 'اتصل بنا'),
            'explore_vehicles' => array('fr' => 'Explorer le catalogue', 'ar' => 'استكشف الكتالوج'),
            'search_placeholder' => array('fr' => 'Rechercher une marque, un modèle, une finition...', 'ar' => 'ابحث عن ماركة، موديل، فئة...'),
            'search' => array('fr' => 'Rechercher', 'ar' => 'بحث'),
            'featured' => array('fr' => 'Sélection en vedette', 'ar' => 'سيارات مختارة'),
            'available' => array('fr' => 'Disponible', 'ar' => 'متاحة'),
            'reserved' => array('fr' => 'Réservée', 'ar' => 'محجوزة'),
            'sold' => array('fr' => 'Vendue', 'ar' => 'مباعة'),
            'view_details' => array('fr' => 'Découvrir', 'ar' => 'عرض التفاصيل'),
            'year' => array('fr' => 'Année', 'ar' => 'السنة'),
            'mileage' => array('fr' => 'Kilométrage', 'ar' => 'المسافة'),
            'fuel' => array('fr' => 'Carburant', 'ar' => 'الوقود'),
            'transmission' => array('fr' => 'Boîte de vitesses', 'ar' => 'ناقل الحركة'),
            'price' => array('fr' => 'Prix', 'ar' => 'الثمن'),
            'brand' => array('fr' => 'Marque', 'ar' => 'الماركة'),
            'model' => array('fr' => 'Modèle', 'ar' => 'الموديل'),
            'version' => array('fr' => 'Finition', 'ar' => 'النسخة'),
            'body_type' => array('fr' => 'Carrosserie', 'ar' => 'الهيكل'),
            'city' => array('fr' => 'Ville', 'ar' => 'المدينة'),
            'color' => array('fr' => 'Couleur', 'ar' => 'اللون'),
            'engine' => array('fr' => 'Cylindrée', 'ar' => 'سعة المحرك'),
            'power' => array('fr' => 'Puissance', 'ar' => 'القوة'),
            'doors' => array('fr' => 'Portes', 'ar' => 'الأبواب'),
            'description' => array('fr' => 'Présentation du véhicule', 'ar' => 'وصف السيارة'),
            'specifications' => array('fr' => 'Fiche technique', 'ar' => 'المواصفات التقنية'),
            'related_vehicles' => array('fr' => 'Véhicules similaires', 'ar' => 'سيارات مشابهة'),
            'filters' => array('fr' => 'Filtres', 'ar' => 'الفلاتر'),
            'apply_filters' => array('fr' => 'Appliquer les filtres', 'ar' => 'تطبيق الفلاتر'),
            'clear_filters' => array('fr' => 'Réinitialiser', 'ar' => 'إعادة ضبط'),
            'results_count' => array('fr' => '%d véhicule(s) disponible(s)', 'ar' => '%d سيارة مطابقة'),
            'sort_by' => array('fr' => 'Trier par', 'ar' => 'ترتيب حسب'),
            'newest' => array('fr' => 'Plus récents', 'ar' => 'الأحدث'),
            'oldest' => array('fr' => 'Plus anciens', 'ar' => 'الأقدم'),
            'price_low_high' => array('fr' => 'Prix croissant', 'ar' => 'السعر تصاعدياً'),
            'price_high_low' => array('fr' => 'Prix décroissant', 'ar' => 'السعر تنازلياً'),
            'mileage_low_high' => array('fr' => 'Kilométrage croissant', 'ar' => 'المسافة تصاعدياً'),
            'no_results' => array('fr' => 'Aucun véhicule trouvé', 'ar' => 'لم يتم العثور على سيارات'),
            'contact_whatsapp' => array('fr' => 'Discuter sur WhatsApp', 'ar' => 'تواصل عبر واتساب'),
            'contact_phone' => array('fr' => 'Appeler un conseiller', 'ar' => 'اتصل بمستشار'),
            'name' => array('fr' => 'Nom complet', 'ar' => 'الاسم الكامل'),
            'email' => array('fr' => 'Email', 'ar' => 'البريد الإلكتروني'),
            'phone' => array('fr' => 'Téléphone', 'ar' => 'الهاتف'),
            'message' => array('fr' => 'Message', 'ar' => 'الرسالة'),
            'subject' => array('fr' => 'Sujet', 'ar' => 'الموضوع'),
            'send' => array('fr' => 'Envoyer', 'ar' => 'إرسال'),
            'sending' => array('fr' => 'Envoi en cours...', 'ar' => 'جاري الإرسال...'),
            'success' => array('fr' => 'Succès', 'ar' => 'تم بنجاح'),
            'error' => array('fr' => 'Erreur', 'ar' => 'خطأ'),
            'error_connection' => array('fr' => 'Erreur de connexion. Veuillez réessayer.', 'ar' => 'خطأ في الاتصال. يرجى المحاولة مرة أخرى.'),
            'why_choose' => array('fr' => 'L\'exigence MatrixCars', 'ar' => 'معايير MatrixCars'),
            'latest_vehicles' => array('fr' => 'Dernières arrivées', 'ar' => 'أحدث الوصولات'),
            'all_vehicles' => array('fr' => 'Voir tout le catalogue', 'ar' => 'عرض كل السيارات'),
            'privacy' => array('fr' => 'Politique de confidentialité', 'ar' => 'سياسة الخصوصية'),
            'legal_notice' => array('fr' => 'Mentions légales', 'ar' => 'الإشعارات القانونية'),
            'legal_nav_label' => array('fr' => 'Informations légales', 'ar' => 'المعلومات القانونية'),
            'terms' => array('fr' => 'Mentions & Conditions', 'ar' => 'الشروط العامة'),
            'copyright' => array('fr' => 'Tous droits réservés', 'ar' => 'جميع الحقوق محفوظة'),
            'min' => array('fr' => 'Min', 'ar' => 'الأدنى'),
            'max' => array('fr' => 'Max', 'ar' => 'الأقصى'),
            'km' => array('fr' => 'km', 'ar' => 'كم'),
            'dh' => array('fr' => 'DH', 'ar' => 'درهم'),
            'manual' => array('fr' => 'Manuelle', 'ar' => 'يدوي'),
            'automatic' => array('fr' => 'Automatique', 'ar' => 'أوتوماتيك'),
            'petrol' => array('fr' => 'Essence', 'ar' => 'بنزين'),
            'diesel' => array('fr' => 'Diesel', 'ar' => 'غازوال'),
            'hybrid' => array('fr' => 'Hybride', 'ar' => 'هجين'),
            'electric' => array('fr' => 'Électrique', 'ar' => 'كهربائية'),
            'sedan' => array('fr' => 'Berline', 'ar' => 'سيدان'),
            'suv' => array('fr' => 'SUV', 'ar' => 'SUV'),
            'hatchback' => array('fr' => 'Citadine', 'ar' => 'هاتشباك'),
            'coupe' => array('fr' => 'Coupé', 'ar' => 'كوبيه'),
            'convertible' => array('fr' => 'Cabriolet', 'ar' => 'مكشوفة'),
            'pickup' => array('fr' => 'Pick-up', 'ar' => 'بيك أب'),
            'phone_required' => array('fr' => 'Téléphone', 'ar' => 'الهاتف'),
            'email_optional' => array('fr' => 'Email (optionnel)', 'ar' => 'البريد الإلكتروني (اختياري)'),
            'select_subject' => array('fr' => 'Sélectionnez un sujet', 'ar' => 'اختر الموضوع'),
            'your_request' => array('fr' => 'Votre demande', 'ar' => 'طلبك'),
            'choose_option' => array('fr' => 'Choisissez une option', 'ar' => 'اختر خياراً'),
            'sub_catalog' => array('fr' => 'Un véhicule du catalogue', 'ar' => 'سيارة من الكتالوج'),
            'sub_sell' => array('fr' => 'Vendre mon véhicule', 'ar' => 'بيع سيارتي'),
            'sub_search' => array('fr' => 'Lancer une recherche', 'ar' => 'إطلاق بحث مخصص'),
            'sub_expertise' => array('fr' => 'L\'expertise 130 points', 'ar' => 'فحص 130 نقطة'),
            'sub_other' => array('fr' => 'Autre demande', 'ar' => 'استفسار آخر'),
            'search_for_me_title' => array('fr' => 'Vous ne trouvez pas votre voiture ?', 'ar' => 'لم تجد سيارتك بعد؟'),
            'search_for_me_desc' => array('fr' => 'Notre catalogue ne montre que des véhicules réellement disponibles. Dites-nous ce que vous cherchez : nous partons le trouver pour vous, et nous l’inspectons avant de vous le présenter.', 'ar' => 'كتالوجنا يعرض فقط السيارات المتاحة فعلياً. أخبرنا بما تبحث عنه: سنبحث عنها لك في شبكتنا ونفحصها قبل تقديمها لك.'),
            'search_for_me_btn' => array('fr' => 'Recherche sur mesure', 'ar' => 'بحث مخصص'),
            'search_page_title' => array('fr' => 'Recherche personnalisée', 'ar' => 'بحث مخصص عن سيارة'),
            'search_page_subtitle' => array('fr' => 'Dites-nous ce que vous cherchez — nous partons le trouver pour vous.', 'ar' => 'أخبرنا بمواصفات سيارتك — وسنتولى العثور عليها وفحصها.'),
            'search_feature_1' => array('fr' => 'Notre réseau se met en marche', 'ar' => 'شبكتنا تتحرك لأجلك'),
            'search_feature_1_desc' => array('fr' => 'Vendeurs particuliers et professionnels, partout au Maroc.', 'ar' => 'بائعون خواص ومهنيون في جميع أنحاء المغرب.'),
            'search_feature_2' => array('fr' => 'Même niveau d’exigence', 'ar' => 'نفس مستوى الصرامة'),
            'search_feature_2_desc' => array('fr' => 'Le véhicule trouvé passe le même contrôle que ceux du catalogue. Sans exception.', 'ar' => 'تخضع السيارة لنفس فحص الـ 130 نقطة المعتمد في كتالوجنا.'),
            'search_feature_3' => array('fr' => 'Aucun engagement', 'ar' => 'بدون أي التزام'),
            'search_feature_3_desc' => array('fr' => 'Lancer une recherche est gratuit, et vous restez libre de dire non.', 'ar' => 'إطلاق البحث مجاني تماماً، ولك كامل الحرية في القبول أو الرفض.'),
            'search_field_brand' => array('fr' => 'Marque souhaitée', 'ar' => 'الماركة المطلوبة'),
            'search_field_model' => array('fr' => 'Modèle souhaité', 'ar' => 'الموديل المطلوب'),
            'search_field_budget_min' => array('fr' => 'Budget minimum (DH)', 'ar' => 'الميزانية الدنيا (درهم)'),
            'search_field_budget_max' => array('fr' => 'Budget maximum (DH)', 'ar' => 'الميزانية القصوى (درهم)'),
            'search_field_year_min' => array('fr' => 'Année minimum', 'ar' => 'السنة الدنيا'),
            'search_field_year_max' => array('fr' => 'Année maximum', 'ar' => 'السنة القصوى'),
            'search_field_km_min' => array('fr' => 'Kilométrage minimum', 'ar' => 'المسافة الدنيا'),
            'search_field_km_max' => array('fr' => 'Kilométrage maximum', 'ar' => 'المسافة القصوى'),
            'search_field_fuel' => array('fr' => 'Carburant', 'ar' => 'الوقود'),
            'search_field_trans' => array('fr' => 'Boîte de vitesses', 'ar' => 'ناقل الحركة'),
            'search_field_city' => array('fr' => 'Ville', 'ar' => 'المدينة'),
            'search_field_details' => array('fr' => 'Précisez votre besoin (Couleur, options, usage, délai…)', 'ar' => 'حدد احتياجك (اللون، الخيارات، الاستخدام، المهلة...)'),
            // Expertise 130 Points
            'expertise_hero_title' => array('fr' => '130 points de contrôle, six grands axes d\'expertise, zéro mauvaise surprise.', 'ar' => '130 نقطة فحص، ستة محاور خبرة، وصفر مفاجآت.'),
            'expertise_hero_desc' => array('fr' => 'La confiance ne se décrète pas, elle se vérifie. Avant d\'être mis en vente, chaque véhicule expertisé passe entre les mains de nos techniciens pour une inspection complète de 130 points de contrôle, regroupés en six axes.', 'ar' => 'الثقة لا تُفرض بل تُثبت. قبل عرض أي سيارة للبيع، تخضع لفحص تقني شامل من 130 نقطة موزعة على ستة محاور.'),
            'expertise_axis_01' => array('fr' => 'Mécanique', 'ar' => 'الميكانيك'),
            'expertise_axis_01_desc' => array('fr' => 'Moteur, boîte de vitesses, embrayage, transmission, niveaux, fuites et bruits anormaux. Essai routier systématique.', 'ar' => 'المحرك، علبة السرعة، القابض، نقل الحركة، التسريبات والأصوات غير الطبيعية مع تجربة قيادة منهجية.'),
            'expertise_axis_02' => array('fr' => 'Carrosserie', 'ar' => 'الهيكل'),
            'expertise_axis_02_desc' => array('fr' => 'État des tôles, alignement des ouvrants, jeux, traces de choc, reprises de peinture et mesure d\'épaisseur.', 'ar' => 'حالة الهيكل، محاذاة الأبواب، آثار الصدمات، إعادة الطلاء وقياس سمك الطلاء.'),
            'expertise_axis_03' => array('fr' => 'Freinage', 'ar' => 'الفرامل'),
            'expertise_axis_03_desc' => array('fr' => 'Plaquettes, disques, circuit hydraulique, frein de stationnement et efficacité réelle mesurée à l\'essai.', 'ar' => 'صفائح وأقراص الفرامل، الدائرة الهيدروليكية، فرامل التوقف والفعالية الفعلية أثناء التجربة.'),
            'expertise_axis_04' => array('fr' => 'Pneumatiques', 'ar' => 'الإطارات'),
            'expertise_axis_04_desc' => array('fr' => 'Usure, âge, pression, homogénéité des quatre pneus et état de la roue de secours.', 'ar' => 'التآكل، العمر، الضغط، تجانس الإطارات الأربعة وحالة العجلة الاحتياطية.'),
            'expertise_axis_05' => array('fr' => 'Habitacle', 'ar' => 'المقصورة'),
            'expertise_axis_05_desc' => array('fr' => 'Sièges, garnitures, climatisation, vitres, sécurité enfants et tous les équipements de confort annoncés.', 'ar' => 'المقاعد، التنجيد، التكييف، النوافذ، أمان الأطفال وجميع تجهيزات الراحة.'),
            'expertise_axis_06' => array('fr' => 'Électronique et diagnostic', 'ar' => 'الإلكترونيات والتشخيص'),
            'expertise_axis_06_desc' => array('fr' => 'Lecture des codes défaut à la valise, capteurs, aides à la conduite, éclairage et multimédia.', 'ar' => 'فحص الأعطال بالكمبيوتر، المستشعرات، أنظمة مساعدة القيادة، الإضاءة والوسائط.'),
            'expertise_rating_title' => array('fr' => 'Comment lire les notes', 'ar' => 'كيفية قراءة التقييمات'),
            'expertise_rating_desc' => array('fr' => 'Chaque axe reçoit une note sur 5, reportée directement sur la fiche du véhicule, avec une note globale. Vous savez ce que vaut la voiture avant même de vous déplacer.', 'ar' => 'يحصل كل محور على تقييم من 5 يظهر في بطاقة السيارة مع تقييم إجمالي واضح قبل معاينتك للسيارة.'),
            'expertise_rating_5' => array('fr' => 'État neuf ou quasi neuf — rien à prévoir.', 'ar' => 'حالة جديدة أو شبه جديدة — لا توجد مصاريف متوقعة.'),
            'expertise_rating_4' => array('fr' => 'Très bon état — usure normale pour l\'âge et le kilométrage.', 'ar' => 'حالة جيدة جداً — استهلاك طبيعي مقارنة بالسنة والمسافة.'),
            'expertise_rating_3' => array('fr' => 'Bon état — un entretien à prévoir à court terme, annoncé sur la fiche.', 'ar' => 'حالة جيدة — صيانة خفيفة متوقعة قريباً ومعلنة بوضوح.'),
            'expertise_rating_2' => array('fr' => 'État moyen — intervention nécessaire, répercutée dans le prix.', 'ar' => 'حالة متوسطة — يتطلب تدخلاً تقنياً منعكساً في السعر.'),
            'expertise_rating_1' => array('fr' => 'En dessous de nos critères — le véhicule ne rejoint pas le catalogue.', 'ar' => 'دون معاييرنا — لا يتم قبول السيارة في الكتالوج.'),
            'expertise_note' => array('fr' => 'Nous ne publions pas la liste des 130 points un par un : elle n\'apprendrait rien à personne. Ce qui compte pour vous, c\'est le résultat par grande catégorie — clair, lisible, sans jargon, et honnête y compris quand il est moyen.', 'ar' => 'لا ننشر قائمة الـ 130 نقطة بشكل تقني معقد، بل نمنحك خلاصة واضحة وصادقة لكل محور رئيسي.'),
            'expertise_cta' => array('fr' => 'Voir les véhicules expertisés', 'ar' => 'تصفح السيارات المفحوصة'),
            'expertise_section_title' => array('fr' => 'Expertiser un véhicule — 130 points de contrôle', 'ar' => 'فحص شامل — 130 نقطة تحكم'),
            'expertise_section_desc' => array('fr' => 'Mécanique, carrosserie, freinage, pneumatiques, habitacle, électronique : chaque véhicule expertisé est passé au crible sur six axes pour une transparence totale.', 'ar' => 'الميكانيك، الهيكل، الفرامل، الإطارات، المقصورة والإلكترونيات: كل سيارة تمر بفحص دقيق عبر ستة محاور لضمان الشفافية التامة.'),
            'expertise_section_link' => array('fr' => 'Découvrir le protocole', 'ar' => 'اكتشف منهجية الفحص'),
            // New Design System & UI strings
            'browse_by_category' => array('fr' => 'Parcourir par silhouette', 'ar' => 'تصفح حسب نوع الهيكل'),
            'browse_by_category_sub' => array('fr' => 'Des citadines agiles aux SUV de prestige, sélectionnez la carrosserie adaptée à votre conduite.', 'ar' => 'من السيارات الحضرية إلى سيارات الدفع الرباعي الفاخرة، اختر الفئة المناسبة لك.'),
            'all_categories' => array('fr' => 'Toutes', 'ar' => 'الكل'),
            'all_brands' => array('fr' => 'Toutes les marques', 'ar' => 'جميع الماركات'),
            'all_models' => array('fr' => 'Tous les modèles', 'ar' => 'جميع الموديلات'),
            'all_statuses' => array('fr' => 'Tous les statuts', 'ar' => 'جميع الحالات'),
            'all_cities' => array('fr' => 'Toutes les villes', 'ar' => 'جميع المدن'),
            'status' => array('fr' => 'Disponibilité', 'ar' => 'الحالة'),
            'budget_max' => array('fr' => 'Budget max', 'ar' => 'الميزانية القصوى'),
            'vehicles_count_label' => array('fr' => 'véhicule(s)', 'ar' => 'سيارة'),
            'close' => array('fr' => 'Fermer', 'ar' => 'إغلاق'),
            'previous' => array('fr' => 'Précédent', 'ar' => 'السابق'),
            'next' => array('fr' => 'Suivant', 'ar' => 'التالي'),
            'remove' => array('fr' => 'Retirer', 'ar' => 'إزالة'),
            'open_gallery' => array('fr' => 'Agrandir la photo', 'ar' => 'تكبير الصورة'),
            'photo_count' => array('fr' => 'photos', 'ar' => 'صور'),
            'ttc' => array('fr' => 'TTC · Clé en main', 'ar' => 'شامل الضرائب'),
            'certified_130' => array('fr' => 'Contrôle 130 points', 'ar' => 'مفحوصة بـ 130 نقطة'),
            'max_files_error' => array('fr' => 'Maximum 10 photos autorisées.', 'ar' => 'الحد الأقصى هو 10 صور.'),
            'file_type_error' => array('fr' => 'Format non pris en charge (JPG, PNG ou WebP uniquement).', 'ar' => 'صيغة الملف غير مدعومة (JPG, PNG, WebP فقط).'),
            'file_size_error' => array('fr' => 'Chaque photo doit faire moins de 5 Mo.', 'ar' => 'حجم كل صورة يجب أن لا يتجاوز 5 ميجابايت.'),
            'sell_process_title' => array('fr' => 'Vendre avec MatrixCars en 3 étapes', 'ar' => 'بع سيارتك مع MatrixCars في 3 خطوات'),
            'back_to_catalogue' => array('fr' => 'Retour au catalogue', 'ar' => 'العودة إلى الكتالوج'),
            'showroom_location' => array('fr' => 'Showroom Casablanca', 'ar' => 'صالة العرض الدار البيضاء'),
            'opening_hours' => array('fr' => 'Horaires d\'ouverture', 'ar' => 'ساعات العمل'),
            'skip_to_content' => array('fr' => 'Aller au contenu principal', 'ar' => 'انتقل إلى المحتوى الرئيسي'),
            'brands_showcase_eyebrow' => array('fr' => 'Constructeurs & Sélection', 'ar' => 'العلامات المختارة'),
            'brands_showcase_title' => array('fr' => 'Découvrez les plus grandes marques automobiles', 'ar' => 'اكتشف أرقى العلامات التجارية للسيارات في العالم'),
            'brands_showcase_aria' => array('fr' => 'Galerie des marques automobiles représentées', 'ar' => 'شريط العلامات التجارية للسيارات'),
            'brands_filter_aria' => array('fr' => 'Filtrer le catalogue par marque :', 'ar' => 'تصفية الكتالوج حسب الماركة:'),
            // Legal Pages (Privacy Policy & Legal Notice)
            'privacy_eyebrow' => array('fr' => 'Protection des données · Loi 09-08', 'ar' => 'حماية المعطيات الشخصية · القانون 09-08'),
            'privacy_subtitle' => array('fr' => 'Comment nous traitons vos données personnelles.', 'ar' => 'كيف نتعامل مع معطياتكم الشخصية.'),
            'privacy_intro' => array('fr' => 'MatrixCars s\'engage à respecter la confidentialité des données personnelles communiquées par ses visiteurs et clients.', 'ar' => 'تلتزم MatrixCars باحترام خصوصية المعطيات الشخصية التي يقدمها زوارها وعملاؤها.'),
            'privacy_h_data' => array('fr' => 'Données collectées et finalité', 'ar' => 'المعطيات المجمعة والغرض منها'),
            'privacy_p_data' => array('fr' => 'Les informations collectées via les formulaires de contact, de demande de renseignements ou de vente de véhicules sont utilisées uniquement pour le traitement et le suivi des demandes.', 'ar' => 'تُستخدم المعلومات التي يتم جمعها عبر استمارات الاتصال أو طلبات المعلومات أو بيع السيارات حصرياً لمعالجة الطلبات وتتبعها.'),
            'privacy_h_retention' => array('fr' => 'Durée de conservation', 'ar' => 'مدة الاحتفاظ بالمعطيات'),
            'privacy_p_retention' => array('fr' => 'Les données personnelles sont conservées pendant la durée nécessaire au traitement des demandes et conformément à la législation applicable.', 'ar' => 'يتم الاحتفاظ بالمعطيات الشخصية للمدة اللازمة لمعالجة الطلبات ووفقاً للتشريعات المعمول بها.'),
            'privacy_h_third' => array('fr' => 'Communication à des tiers', 'ar' => 'مشاركة المعطيات مع أطراف ثالثة'),
            'privacy_p_third' => array('fr' => 'Vos données personnelles ne sont ni vendues ni communiquées à des tiers à des fins commerciales.', 'ar' => 'لا يتم بيع معطياتكم الشخصية أو نقلها إلى أي أطراف ثالثة لأغراض تجارية.'),
            'privacy_h_rights' => array('fr' => 'Vos droits', 'ar' => 'حقوقكم'),
            'privacy_p_rights' => array('fr' => 'Conformément à la législation marocaine relative à la protection des données personnelles, notamment la loi 09-08, vous pouvez demander l\'accès, la rectification ou l\'opposition au traitement de vos données dans les conditions prévues par la loi, en écrivant à :', 'ar' => 'وفقاً للتشريع المغربي المتعلق بحماية المعطيات الشخصية، ولا سيما القانون رقم 09-08، يمكنكم طلب الولوج إلى معطياتكم أو تصحيحها أو التعرض على معالجتها ضمن الشروط المنصوص عليها قانوناً، وذلك عبر مراسلتنا على البريد الإلكتروني:'),
            'privacy_email_placeholder' => array('fr' => '[Votre adresse e-mail]', 'ar' => '[عنوان بريدكم الإلكتروني]'),
            'legal_eyebrow' => array('fr' => 'Informations réglementaires', 'ar' => 'المعلومات التنظيمية'),
            'legal_subtitle' => array('fr' => 'Informations légales relatives au site MatrixCars.', 'ar' => 'المعلومات القانونية المتعلقة بموقع MatrixCars.'),
            'legal_h_publisher' => array('fr' => 'Éditeur du site', 'ar' => 'ناشر الموقع'),
            'legal_p_publisher' => array('fr' => 'Le site MatrixCars est édité sous le nom commercial <strong>MatrixCars</strong>, spécialisé dans la présentation et la commercialisation de véhicules automobiles.', 'ar' => 'يُدار موقع MatrixCars تحت الاسم التجاري <strong>MatrixCars</strong>، المتخصص في عرض وتسويق السيارات.'),
            'legal_label_address' => array('fr' => 'Adresse :', 'ar' => 'العنوان :'),
            'legal_label_email' => array('fr' => 'E-mail :', 'ar' => 'البريد الإلكتروني :'),
            'legal_label_phone' => array('fr' => 'Téléphone :', 'ar' => 'الهاتف :'),
            'legal_address_placeholder' => array('fr' => '[Adresse professionnelle], Casablanca – Maroc.', 'ar' => '[العنوان المهني]، الدار البيضاء – المغرب.'),
            'legal_email_placeholder' => array('fr' => '[Adresse e-mail]', 'ar' => '[البريد الإلكتروني]'),
            'legal_phone_placeholder' => array('fr' => '[Numéro de téléphone]', 'ar' => '[رقم الهاتف]'),
            'legal_h_vehicles' => array('fr' => 'Informations sur les véhicules', 'ar' => 'المعلومات الخاصة بالسيارات'),
            'legal_p_vehicles' => array('fr' => 'Les informations relatives aux véhicules présentés sur le site sont communiquées à titre indicatif et peuvent évoluer, notamment concernant les prix, les caractéristiques et la disponibilité des véhicules.', 'ar' => 'تُقدّم المعلومات المتعلقة بالسيارات المعروضة في الموقع على سبيل الاسترشاد فقط، وقد تخضع للتغيير، لا سيما فيما يخص الأسعار والمواصفات وتوفر السيارات.'),
            'legal_h_ip' => array('fr' => 'Propriété intellectuelle', 'ar' => 'الملكية الفكرية'),
            'legal_p_ip_1' => array('fr' => 'Les contenus, textes, visuels, éléments graphiques et identité visuelle du site MatrixCars sont protégés par les droits de propriété intellectuelle et ne peuvent être reproduits sans autorisation.', 'ar' => 'تخضع جميع المحتويات والنصوص والصور والعناصر الرسومية والهوية البصرية لموقع MatrixCars للحماية بموجب حقوق الملكية الفكرية، ولا يجوز نسخها أو استنساخها دون إذن مسبق.'),
            'legal_p_ip_2' => array('fr' => 'Les marques et logos des constructeurs automobiles restent la propriété de leurs détenteurs respectifs.', 'ar' => 'تظل العلامات التجارية وشعارات مصنعي السيارات ملكاً لأصحابها المعنيين.'),
            'legal_h_law' => array('fr' => 'Droit applicable', 'ar' => 'القانون المطبق'),
            'legal_p_law' => array('fr' => 'Le site MatrixCars est soumis au droit marocain.', 'ar' => 'يخضع موقع MatrixCars للقانون المغربي.'),
        );

        $lang = mc_get_current_lang();
        if (isset($strings[$key][$lang])) {
            return $strings[$key][$lang];
        }
        return isset($strings[$key]['fr']) ? $strings[$key]['fr'] : $key;
    }
}

// ============================================
// PERFORMANCE: RESOURCE HINTS & ASSETS
// ============================================
function mc_resource_hints($urls, $relation_type) {
    if ($relation_type === 'preconnect') {
        $urls[] = array(
            'href'        => 'https://fonts.googleapis.com',
            'crossorigin' => false,
        );
        $urls[] = array(
            'href'        => 'https://fonts.gstatic.com',
            'crossorigin' => 'anonymous',
        );
    }
    return $urls;
}
add_filter('wp_resource_hints', 'mc_resource_hints', 10, 2);

function mc_enqueue_assets() {
    $theme_dir = get_template_directory();
    $theme_uri = get_template_directory_uri();

    $main_css_ver = file_exists($theme_dir . '/assets/css/main.css') ? filemtime($theme_dir . '/assets/css/main.css') : '2.0.0';
    $rtl_css_ver  = file_exists($theme_dir . '/assets/css/rtl.css') ? filemtime($theme_dir . '/assets/css/rtl.css') : '2.0.0';
    $main_js_ver  = file_exists($theme_dir . '/assets/js/main.js') ? filemtime($theme_dir . '/assets/js/main.js') : '2.0.0';

    wp_enqueue_style(
        'mc-fonts',
        'https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap',
        array(),
        null
    );
    wp_enqueue_style('mc-main', $theme_uri . '/assets/css/main.css', array('mc-fonts'), $main_css_ver);

    if (mc_get_current_lang() === 'ar') {
        wp_enqueue_style('mc-rtl', $theme_uri . '/assets/css/rtl.css', array('mc-main'), $rtl_css_ver);
    }

    wp_enqueue_script('mc-main', $theme_uri . '/assets/js/main.js', array('jquery'), $main_js_ver, true);

    wp_localize_script('mc-main', 'mcData', array(
        'ajaxUrl'  => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('mc_main_nonce'),
        'lang'     => mc_get_current_lang(),
        'themeUrl' => $theme_uri,
        'strings'  => array(
            'error'         => mc_t('error_connection'),
            'sending'       => mc_t('sending'),
            'send'          => mc_t('send'),
            'model'         => mc_t('model'),
            'allModels'     => mc_t('all_models'),
            'close'         => mc_t('close'),
            'prev'          => mc_t('previous'),
            'next'          => mc_t('next'),
            'remove'        => mc_t('remove'),
            'maxFilesError' => mc_t('max_files_error'),
            'fileTypeError' => mc_t('file_type_error'),
            'fileSizeError' => mc_t('file_size_error'),
        ),
    ));

    if (is_page_template('page-vehicles.php') || is_post_type_archive('mc_vehicle') || is_tax(array('mc_brand', 'mc_model', 'mc_body_type', 'mc_fuel_type', 'mc_transmission', 'mc_city'))) {
        $filters_ver = file_exists($theme_dir . '/assets/js/filters.js') ? filemtime($theme_dir . '/assets/js/filters.js') : '2.0.0';
        wp_enqueue_script('mc-filters', $theme_uri . '/assets/js/filters.js', array('jquery', 'mc-main'), $filters_ver, true);
    }

    if (is_singular('mc_vehicle')) {
        $gallery_ver = file_exists($theme_dir . '/assets/js/gallery.js') ? filemtime($theme_dir . '/assets/js/gallery.js') : '2.0.0';
        wp_enqueue_script('mc-gallery', $theme_uri . '/assets/js/gallery.js', array('mc-main'), $gallery_ver, true);
    }

    if (is_page_template('page-sell-your-car.php')) {
        $sub_ver = file_exists($theme_dir . '/assets/js/submission.js') ? filemtime($theme_dir . '/assets/js/submission.js') : '2.0.0';
        wp_enqueue_script('mc-submission', $theme_uri . '/assets/js/submission.js', array('jquery', 'mc-main'), $sub_ver, true);
    }
}
add_action('wp_enqueue_scripts', 'mc_enqueue_assets');

// ============================================
// BODY CLASS & SEO META
// ============================================
function mc_body_class($classes) {
    $lang = mc_get_current_lang();
    $classes[] = 'lang-' . $lang;
    $classes[] = $lang === 'ar' ? 'is-rtl' : 'is-ltr';
    return $classes;
}
add_filter('body_class', 'mc_body_class');

function mc_meta_description() {
    // Do not duplicate meta descriptions if an SEO plugin is active
    if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || class_exists('AIOSEO\\Plugin\\AIOSEO')) {
        return;
    }
    $lang = mc_get_current_lang();
    if (is_singular('mc_vehicle')) {
        $specs = mc_get_vehicle_specs(get_the_ID());
        $parts = array_filter(array(
            get_the_title(),
            $specs['year'],
            $specs['mileage'] ? mc_format_number($specs['mileage']) . ' km' : '',
            $specs['fuel'],
            $specs['transmission'],
            mc_vehicle_price(get_the_ID()),
        ));
        $desc = implode(' · ', $parts);
    } else {
        $desc = $lang === 'ar'
            ? 'MatrixCars — صالة عرض سيارات فاخرة ومختارة في المغرب. سيارات مفحوصة بـ 130 نقطة، شفافية تامة ومرافقة شخصية.'
            : 'MatrixCars — Showroom automobile premium à Casablanca. Véhicules sélectionnés, inspectés sur 130 points de contrôle et accompagnement sur mesure.';
    }
    echo '<meta name="description" content="' . esc_attr(wp_strip_all_tags($desc)) . '">' . "\n";
}
add_action('wp_head', 'mc_meta_description', 5);

// ============================================
// INLINE SVG ICONS
// ============================================
function mc_icon($name) {
    $icons = array(
        'search'        => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>',
        'calendar'      => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>',
        'gauge'         => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m12 14 4-4M3.34 19a10 10 0 1 1 17.32 0"/></svg>',
        'fuel'          => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18M3 22h12M15 10h2a2 2 0 0 1 2 2v3a2 2 0 0 0 2 2v0a2 2 0 0 0 2-2V9.83a2 2 0 0 0-.59-1.42L18 4M7 8h4"/></svg>',
        'gear'          => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
        'location'      => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
        'phone'         => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
        'mail'          => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
        'whatsapp'      => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>',
        'arrow-right'   => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>',
        'arrow-left'    => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>',
        'chevron-left'  => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>',
        'chevron-right' => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>',
        'shield'        => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
        'check'         => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
        'star'          => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
        'upload'        => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>',
        'x'             => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
        'menu'          => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',
        'filter'        => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>',
        'expand'        => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>',
        'clock'         => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
        'car'           => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 16H9m10 0h3v-3.15a1 1 0 0 0-.84-.99L16 11l-2.7-3.6a1 1 0 0 0-.8-.4H5.24a2 2 0 0 0-1.8 1.1l-.8 1.63A6 6 0 0 0 2 12.42V16h2"/><circle cx="6.5" cy="16.5" r="2.5"/><circle cx="16.5" cy="16.5" r="2.5"/></svg>',
    );
    return isset($icons[$name]) ? $icons[$name] : '';
}

/**
 * Distinct bespoke vector side-profile silhouette SVG per vehicle body type.
 */
function mc_body_type_icon($term_or_slug) {
    $raw = '';
    if (is_object($term_or_slug)) {
        $raw = ($term_or_slug->slug ?? '') . ' ' . ($term_or_slug->name ?? '');
    } else {
        $raw = (string) $term_or_slug;
    }
    $key = strtolower(remove_accents($raw));

    $silhouettes = array(
        'suv' => '<svg class="mc-category-tile__icon" aria-hidden="true" viewBox="0 0 68 30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 19.5h4.5m11 0h25m11 0H62l.8-5.2c.2-1.8-1.2-3.4-3-4l-4.5-1.4-4-6.2C50.4 1.6 49 1 47.4 1H23.5c-2.2 0-4.2 1-5.5 2.7L12.5 11H7.2C5.2 11 3.8 12.6 4 14.5l1 5z"/><path d="M22.5 4.2h12.2v6.6H16l5-5.6c.4-.6 1-1 1.5-1zm15.2 0h9.4c1 0 1.8.5 2.4 1.3l3.3 5.3H37.7V4.2z"/><path d="M23 1h23" stroke-width="1.1"/><circle cx="15" cy="20.5" r="5" fill="var(--mc-surface)"/><circle cx="15" cy="20.5" r="2" stroke-width="1.2"/><circle cx="51" cy="20.5" r="5" fill="var(--mc-surface)"/><circle cx="51" cy="20.5" r="2" stroke-width="1.2"/></svg>',
        'berline' => '<svg class="mc-category-tile__icon" aria-hidden="true" viewBox="0 0 68 30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 20h4m10.5 0h27.5m10.5 0h4.5l1-4.5c.2-1.8-1.1-3.4-2.9-3.9L52.5 10l-7.2-5.4C43.7 3.5 41.7 3 39.7 3H25.2c-2.2 0-4.3.9-5.8 2.4L13.5 11.2 7 12.6c-1.8.4-3 2-3 3.9L5 20z"/><path d="M24.8 5.4h11v5.8H17.5l5.4-5c.5-.5 1.2-.8 1.9-.8zm13.8 0h1.4c1.3 0 2.5.4 3.5 1.1l5.5 4.7H38.6V5.4z"/><circle cx="14.5" cy="20.5" r="4.4" fill="var(--mc-surface)"/><circle cx="14.5" cy="20.5" r="1.8" stroke-width="1.2"/><circle cx="52.5" cy="20.5" r="4.4" fill="var(--mc-surface)"/><circle cx="52.5" cy="20.5" r="1.8" stroke-width="1.2"/></svg>',
        'citadine' => '<svg class="mc-category-tile__icon" aria-hidden="true" viewBox="0 0 68 30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9.5 20h3.5m10 0h21m10 0h4l1-6.5c.3-2-.7-4-2.3-5.2L51.5 4.2C50 3.2 48.2 2.8 46.4 2.8H29.5c-2.3 0-4.4 1.1-5.8 2.9l-4.9 6.3-6.4 1.4c-1.8.4-3 2-3 3.8l.1 2.8z"/><path d="M29.2 5.4h8.8v6.2H22.2l4.7-5.4c.6-.5 1.4-.8 2.3-.8zm11.4 0h5.4c1.2 0 2.4.4 3.3 1.1l4.4 5.1H40.6V5.4z"/><circle cx="18" cy="20.5" r="4.3" fill="var(--mc-surface)"/><circle cx="18" cy="20.5" r="1.8" stroke-width="1.2"/><circle cx="49" cy="20.5" r="4.3" fill="var(--mc-surface)"/><circle cx="49" cy="20.5" r="1.8" stroke-width="1.2"/></svg>',
        'coupe' => '<svg class="mc-category-tile__icon" aria-hidden="true" viewBox="0 0 68 30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 20.5h4.5m10.5 0h27m10.5 0h5.5l.8-3.6c.3-1.8-1-3.5-2.8-4L49 11l-9.2-5.4C38 4.6 35.9 4.2 33.8 4.2H24.5c-2.1 0-4.1.7-5.8 2l-6.7 5.5-5.8 1.5C4.5 13.7 3.4 15.2 3.5 17l1 3.5z"/><path d="M23.5 6.8h10.2c1.6 0 3.2.4 4.5 1.2l7.3 4H16.5l5.4-4.6c.5-.4 1-.6 1.6-.6z"/><circle cx="14.5" cy="20.5" r="4.5" fill="var(--mc-surface)"/><circle cx="14.5" cy="20.5" r="1.9" stroke-width="1.2"/><circle cx="52.5" cy="20.5" r="4.5" fill="var(--mc-surface)"/><circle cx="52.5" cy="20.5" r="1.9" stroke-width="1.2"/></svg>',
        'break' => '<svg class="mc-category-tile__icon" aria-hidden="true" viewBox="0 0 68 30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 20h4m10.5 0h28.5m10.5 0h4l1-7.2c.2-1.8-.9-3.6-2.6-4.2L55 3.6c-.8-.6-1.8-.9-2.8-.9H23.5c-2.2 0-4.3 1-5.8 2.6L12 11.4 6.2 13c-1.7.5-2.8 2-2.7 3.8l1 3.2z"/><path d="M23.2 5.2h10.5v6H15.8l5.3-5.2c.6-.5 1.3-.8 2.1-.8zm13.2 0h9.2v6h-9.2v-6zm11.8 0h3.6c.8 0 1.6.3 2.2.9l4.2 5.1h-10v-6z"/><circle cx="14" cy="20.5" r="4.4" fill="var(--mc-surface)"/><circle cx="14" cy="20.5" r="1.8" stroke-width="1.2"/><circle cx="53" cy="20.5" r="4.4" fill="var(--mc-surface)"/><circle cx="53" cy="20.5" r="1.8" stroke-width="1.2"/></svg>',
        'cabriolet' => '<svg class="mc-category-tile__icon" aria-hidden="true" viewBox="0 0 68 30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 20.5h4.5m10.5 0h27.5m10.5 0h4.5l.8-4c.2-1.7-1.1-3.2-2.9-3.5H43.5l-1.5-2.2m-17.8 2.2H17l-4.5-6.2M4.5 20.5l-.8-3.8c-.2-1.7 1-3.2 2.8-3.5l10.5-.2M24 13l18.5.1M33 9.5v3.5m7-3.2v3.2"/><path d="M18 12.8l4.5-6.2" stroke-width="1.7"/><circle cx="14.5" cy="20.5" r="4.4" fill="var(--mc-surface)"/><circle cx="14.5" cy="20.5" r="1.8" stroke-width="1.2"/><circle cx="52.5" cy="20.5" r="4.4" fill="var(--mc-surface)"/><circle cx="52.5" cy="20.5" r="1.8" stroke-width="1.2"/></svg>',
        'pickup' => '<svg class="mc-category-tile__icon" aria-hidden="true" viewBox="0 0 68 30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 20h4m11 0h26m11 0h5.5l.6-7.5c0-1-.8-1.8-1.8-1.8H40V5.2C40 3.4 38.6 2 36.8 2H22c-2 0-3.8 1-4.9 2.7L12.5 11H6.8C5 11 3.6 12.5 3.7 14.3L4.5 20z"/><path d="M22 4.6h6.8v6.2H16.2l3.8-5.1c.5-.7 1.2-1.1 2-1.1zm9.4 0h5.2c.6 0 1 .4 1 1v5.2h-6.2V4.6zM40 10.7v7.5"/><circle cx="14" cy="20.5" r="4.9" fill="var(--mc-surface)"/><circle cx="14" cy="20.5" r="2" stroke-width="1.2"/><circle cx="51" cy="20.5" r="4.9" fill="var(--mc-surface)"/><circle cx="51" cy="20.5" r="2" stroke-width="1.2"/></svg>',
        'monospace' => '<svg class="mc-category-tile__icon" aria-hidden="true" viewBox="0 0 68 30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5.5 20h4m10.5 0h26.5m10.5 0h4l.8-8.2c.2-2.2-.9-4.3-2.8-5.5L51 2.2c-1-.6-2.2-.9-3.4-.9H29.5c-3.5 0-6.8 1.5-9.2 4.1L12.2 12l-4.5 1.2C5.8 13.7 4.6 15.4 4.8 17.3L5.5 20z"/><path d="M29.2 3.9h7.5v7.4H17.5l6.8-6c1.4-.9 3.1-1.4 4.9-1.4zm10.2 0h8.2c1 0 2 .3 2.8.8l5 3.5.3 3.1H39.4V3.9z"/><circle cx="14.5" cy="20.5" r="4.4" fill="var(--mc-surface)"/><circle cx="14.5" cy="20.5" r="1.8" stroke-width="1.2"/><circle cx="51.5" cy="20.5" r="4.4" fill="var(--mc-surface)"/><circle cx="51.5" cy="20.5" r="1.8" stroke-width="1.2"/></svg>',
        'fourgon' => '<svg class="mc-category-tile__icon" aria-hidden="true" viewBox="0 0 68 30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5.5 20.5h4.5m10.5 0h26m10.5 0h4.5V5.2c0-1.8-1.4-3.2-3.2-3.2H25.2c-2.2 0-4.3 1-5.6 2.8l-5.2 6.8-6.4 1.2C6 13.2 4.8 14.8 4.8 16.8l.7 3.7z"/><path d="M25 4.8h6v6.8H18.4l4.4-5.7c.5-.7 1.3-1.1 2.2-1.1zM34.5 2v17.8"/><circle cx="15" cy="20.5" r="4.6" fill="var(--mc-surface)"/><circle cx="15" cy="20.5" r="1.9" stroke-width="1.2"/><circle cx="52" cy="20.5" r="4.6" fill="var(--mc-surface)"/><circle cx="52" cy="20.5" r="1.9" stroke-width="1.2"/></svg>',
    );

    if (strpos($key, 'suv') !== false || strpos($key, '4x4') !== false) {
        return $silhouettes['suv'];
    }
    if (strpos($key, 'citadine') !== false || strpos($key, 'hatchback') !== false) {
        return $silhouettes['citadine'];
    }
    if (strpos($key, 'coupe') !== false) {
        return $silhouettes['coupe'];
    }
    if (strpos($key, 'break') !== false || strpos($key, 'estate') !== false || strpos($key, 'wagon') !== false) {
        return $silhouettes['break'];
    }
    if (strpos($key, 'cabriolet') !== false || strpos($key, 'convertible') !== false || strpos($key, 'roadster') !== false) {
        return $silhouettes['cabriolet'];
    }
    if (strpos($key, 'pick') !== false) {
        return $silhouettes['pickup'];
    }
    if (strpos($key, 'monospace') !== false || strpos($key, 'mpv') !== false) {
        return $silhouettes['monospace'];
    }
    if (strpos($key, 'fourgon') !== false || strpos($key, 'van') !== false || strpos($key, 'utilitaire') !== false) {
        return $silhouettes['fourgon'];
    }
    return $silhouettes['berline'];
}

// ============================================
// VEHICLE QUERIES & VISIBILITY
// ============================================
function mc_visibility_meta_clause() {
    return array(
        'relation' => 'OR',
        array(
            'key'     => '_mc_visibility',
            'compare' => 'NOT EXISTS',
        ),
        array(
            'key'     => '_mc_visibility',
            'value'   => array('hide_from_listings', 'detail_only'),
            'compare' => 'NOT IN',
        ),
    );
}

function mc_get_featured_vehicles($count = 6) {
    return get_posts(array(
        'post_type'      => 'mc_vehicle',
        'post_status'    => 'publish',
        'posts_per_page' => $count,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'meta_query'     => array(
            'relation' => 'AND',
            array('key' => '_mc_featured', 'value' => '1'),
            mc_visibility_meta_clause(),
        ),
    ));
}

function mc_get_latest_vehicles($count = 6) {
    return get_posts(array(
        'post_type'      => 'mc_vehicle',
        'post_status'    => 'publish',
        'posts_per_page' => $count,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'meta_query'     => array(
            mc_visibility_meta_clause(),
        ),
    ));
}

function mc_get_related_vehicles($post_id, $count = 3) {
    $brand_terms = wp_get_post_terms($post_id, 'mc_brand', array('fields' => 'ids'));
    $body_terms  = wp_get_post_terms($post_id, 'mc_body_type', array('fields' => 'ids'));

    $tax_query = array('relation' => 'OR');
    if (!is_wp_error($brand_terms) && !empty($brand_terms)) {
        $tax_query[] = array('taxonomy' => 'mc_brand', 'field' => 'term_id', 'terms' => $brand_terms);
    }
    if (!is_wp_error($body_terms) && !empty($body_terms)) {
        $tax_query[] = array('taxonomy' => 'mc_body_type', 'field' => 'term_id', 'terms' => $body_terms);
    }

    $args = array(
        'post_type'      => 'mc_vehicle',
        'post_status'    => 'publish',
        'posts_per_page' => $count,
        'post__not_in'   => array($post_id),
        'orderby'        => 'date',
        'order'          => 'DESC',
        'meta_query'     => array(mc_visibility_meta_clause()),
    );

    if (count($tax_query) > 1) {
        $args['tax_query'] = $tax_query;
    }

    $related = get_posts($args);

    if (count($related) < $count) {
        $exclude = array_merge(array($post_id), wp_list_pluck($related, 'ID'));
        $fallback = get_posts(array(
            'post_type'      => 'mc_vehicle',
            'post_status'    => 'publish',
            'posts_per_page' => $count - count($related),
            'post__not_in'   => $exclude,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'meta_query'     => array(mc_visibility_meta_clause()),
        ));
        $related = array_merge($related, $fallback);
    }

    return $related;
}

function mc_build_vehicle_query($args = array()) {
    $query = array(
        'post_type'      => 'mc_vehicle',
        'posts_per_page' => isset($args['per_page']) ? (int) $args['per_page'] : 12,
        'paged'          => isset($args['paged']) ? max(1, (int) $args['paged']) : 1,
        'post_status'    => 'publish',
    );

    if (!empty($args['s'])) {
        $query['s'] = sanitize_text_field($args['s']);
    }

    // Taxonomy filters (accepts numeric term ID or slug)
    $tax_map = array(
        'brand'        => 'mc_brand',
        'model'        => 'mc_model',
        'body_type'    => 'mc_body_type',
        'fuel'         => 'mc_fuel_type',
        'transmission' => 'mc_transmission',
        'city'         => 'mc_city',
    );

    $tax_query = array();
    foreach ($tax_map as $param => $taxonomy) {
        if (!empty($args[$param])) {
            $val = $args[$param];
            $tax_query[] = array(
                'taxonomy' => $taxonomy,
                'field'    => is_numeric($val) ? 'term_id' : 'slug',
                'terms'    => is_numeric($val) ? intval($val) : sanitize_title($val),
            );
        }
    }

    if (!empty($tax_query)) {
        $tax_query['relation'] = 'AND';
        $query['tax_query'] = $tax_query;
    }

    // Meta filters + Visibility rule
    $meta_query = array(
        'relation' => 'AND',
        mc_visibility_meta_clause(),
    );

    if (!empty($args['status']) && in_array($args['status'], array('available', 'reserved', 'sold'), true)) {
        $meta_query[] = array(
            'key'     => '_mc_status',
            'value'   => $args['status'],
            'compare' => '=',
        );
    }

    $numeric_ranges = array(
        '_mc_price'   => array('price_min', 'price_max'),
        '_mc_mileage' => array('mileage_min', 'mileage_max'),
        '_mc_year'    => array('year_min', 'year_max'),
    );

    foreach ($numeric_ranges as $meta_key => $keys) {
        $min_val = isset($args[$keys[0]]) && $args[$keys[0]] !== '' ? intval($args[$keys[0]]) : null;
        $max_val = isset($args[$keys[1]]) && $args[$keys[1]] !== '' ? intval($args[$keys[1]]) : null;

        if ($min_val !== null && $min_val >= 0) {
            $meta_query[] = array(
                'key'     => $meta_key,
                'value'   => $min_val,
                'type'    => 'NUMERIC',
                'compare' => '>=',
            );
        }
        if ($max_val !== null && $max_val > 0) {
            $meta_query[] = array(
                'key'     => $meta_key,
                'value'   => $max_val,
                'type'    => 'NUMERIC',
                'compare' => '<=',
            );
        }
    }

    $query['meta_query'] = $meta_query;

    // Sorting
    $sort = isset($args['sort']) ? sanitize_text_field($args['sort']) : 'newest';
    switch ($sort) {
        case 'oldest':
            $query['orderby'] = 'date';
            $query['order']   = 'ASC';
            break;
        case 'price_asc':
            $query['meta_key'] = '_mc_price';
            $query['orderby']  = 'meta_value_num';
            $query['order']    = 'ASC';
            break;
        case 'price_desc':
            $query['meta_key'] = '_mc_price';
            $query['orderby']  = 'meta_value_num';
            $query['order']    = 'DESC';
            break;
        case 'mileage_asc':
            $query['meta_key'] = '_mc_mileage';
            $query['orderby']  = 'meta_value_num';
            $query['order']    = 'ASC';
            break;
        default:
            $query['orderby'] = 'date';
            $query['order']   = 'DESC';
    }

    return $query;
}

/**
 * Sync native CPT & taxonomy archive queries with catalogue filters and visibility rules.
 */
function mc_filter_vehicle_archive_query($query) {
    if (is_admin() || !$query->is_main_query()) {
        return;
    }

    $vehicle_taxes = array('mc_brand', 'mc_model', 'mc_body_type', 'mc_fuel_type', 'mc_transmission', 'mc_city');
    if (!$query->is_post_type_archive('mc_vehicle') && !$query->is_tax($vehicle_taxes)) {
        return;
    }

    $query->set('post_type', 'mc_vehicle');
    $query->set('post_status', 'publish');
    $query->set('posts_per_page', 12);

    $args = array(
        's'            => $_GET['s'] ?? '',
        'brand'        => $_GET['brand'] ?? '',
        'model'        => $_GET['model'] ?? '',
        'body_type'    => $_GET['body_type'] ?? '',
        'fuel'         => $_GET['fuel'] ?? '',
        'transmission' => $_GET['transmission'] ?? '',
        'city'         => $_GET['city'] ?? '',
        'price_min'    => $_GET['price_min'] ?? '',
        'price_max'    => $_GET['price_max'] ?? '',
        'mileage_min'  => $_GET['mileage_min'] ?? '',
        'mileage_max'  => $_GET['mileage_max'] ?? '',
        'year_min'     => $_GET['year_min'] ?? '',
        'year_max'     => $_GET['year_max'] ?? '',
        'status'       => $_GET['status'] ?? '',
        'sort'         => $_GET['sort'] ?? 'newest',
    );

    $built = mc_build_vehicle_query($args);

    if (!empty($built['s'])) {
        $query->set('s', $built['s']);
    }
    if (!empty($built['meta_query'])) {
        $query->set('meta_query', $built['meta_query']);
    }
    if (!empty($built['tax_query'])) {
        $existing_tax = $query->get('tax_query') ?: array();
        $merged_tax = array_merge(array('relation' => 'AND'), $existing_tax, $built['tax_query']);
        $query->set('tax_query', $merged_tax);
    }
    if (!empty($built['meta_key'])) {
        $query->set('meta_key', $built['meta_key']);
    }
    $query->set('orderby', $built['orderby']);
    $query->set('order', $built['order']);
}
add_action('pre_get_posts', 'mc_filter_vehicle_archive_query');

// ============================================
// BRAND -> MODELS HELPER & AJAX HANDLERS
// ============================================
function mc_get_models_for_brand($brand_id = 0) {
    $brand_id = intval($brand_id);
    if (!$brand_id) {
        return array();
    }

    // First look for models attached to published vehicles of this brand
    $vehicle_ids = get_posts(array(
        'post_type'      => 'mc_vehicle',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'tax_query'      => array(
            array(
                'taxonomy' => 'mc_brand',
                'field'    => 'term_id',
                'terms'    => $brand_id,
            ),
        ),
    ));

    if (!empty($vehicle_ids)) {
        $model_ids = wp_get_object_terms($vehicle_ids, 'mc_model', array('fields' => 'ids'));
        if (!is_wp_error($model_ids) && !empty($model_ids)) {
            $terms = get_terms(array(
                'taxonomy'   => 'mc_model',
                'include'    => array_unique($model_ids),
                'hide_empty' => false,
                'orderby'    => 'name',
            ));
            if (!is_wp_error($terms) && !empty($terms)) {
                return $terms;
            }
        }
    }

    // Fallback: return non-empty models if no vehicle explicitly links brand+model
    $terms = get_terms(array(
        'taxonomy'   => 'mc_model',
        'hide_empty' => true,
        'orderby'    => 'name',
    ));
    return is_wp_error($terms) ? array() : $terms;
}

function mc_ajax_set_lang() {
    $lang = isset($_POST['lang']) ? sanitize_text_field($_POST['lang']) : 'fr';
    if (!in_array($lang, array('fr', 'ar'), true)) {
        $lang = 'fr';
    }
    setcookie('mc_lang', $lang, time() + YEAR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN);
    wp_send_json_success(array('lang' => $lang));
}
add_action('wp_ajax_mc_set_lang', 'mc_ajax_set_lang');
add_action('wp_ajax_nopriv_mc_set_lang', 'mc_ajax_set_lang');

function mc_ajax_contact_form() {
    $name    = isset($_POST['name']) ? sanitize_text_field($_POST['name']) : '';
    $email   = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';
    $phone   = isset($_POST['phone']) ? sanitize_text_field($_POST['phone']) : '';
    $subject = isset($_POST['subject']) ? sanitize_text_field($_POST['subject']) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field($_POST['message']) : '';

    if (empty($name) || empty($phone) || empty($message)) {
        wp_send_json_error(array('message' => mc_get_current_lang() === 'ar' ? 'يرجى ملء جميع الحقول المطلوبة' : 'Veuillez remplir tous les champs obligatoires.'));
    }

    if (empty($subject)) {
        wp_send_json_error(array('message' => mc_get_current_lang() === 'ar' ? 'يرجى اختيار موضوع' : 'Veuillez sélectionner un sujet.'));
    }

    if (!empty($email) && !is_email($email)) {
        wp_send_json_error(array('message' => mc_get_current_lang() === 'ar' ? 'البريد الإلكتروني غير صالح' : 'Format d\'email invalide.'));
    }

    $subject_label = mc_t($subject);
    $to = mc_get_setting('contact_email', get_option('admin_email'));
    $subj = '[MatrixCars] ' . $subject_label;

    $body = (mc_get_current_lang() === 'ar')
        ? "الاسم: $name\nالهاتف: $phone\n" . (!empty($email) ? "البريد الإلكتروني: $email\n" : "البريد الإلكتروني: غير متوفر\n") . "\nالموضوع: $subject_label\n\nالرسالة:\n$message"
        : "Nom: $name\nTéléphone: $phone\n" . (!empty($email) ? "Email: $email\n" : "Email: Non fourni\n") . "\nSujet: $subject_label\n\nMessage:\n$message";

    $headers = array();
    if (!empty($email)) {
        $headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
    }

    if (wp_mail($to, $subj, $body, $headers)) {
        $success_msg = mc_get_current_lang() === 'ar' ? 'تم إرسال رسالتك بنجاح. سنتواصل معك قريباً.' : 'Votre demande a été envoyée avec succès. Nous vous contacterons bientôt.';
        wp_send_json_success(array('message' => $success_msg));
    } else {
        $error_msg = mc_get_current_lang() === 'ar' ? 'حدث خطأ أثناء الإرسال. يرجى المحاولة مرة أخرى.' : 'Erreur lors de l\'envoi du message. Veuillez réessayer.';
        wp_send_json_error(array('message' => $error_msg));
    }
}
if (!has_action('wp_ajax_mc_contact_form', 'mc_ajax_contact_form')) {
    add_action('wp_ajax_mc_contact_form', 'mc_ajax_contact_form');
}
if (!has_action('wp_ajax_nopriv_mc_contact_form', 'mc_ajax_contact_form')) {
    add_action('wp_ajax_nopriv_mc_contact_form', 'mc_ajax_contact_form');
}

function mc_ajax_get_models() {
    $brand_id = isset($_POST['brand_id']) ? intval($_POST['brand_id']) : 0;
    if (!$brand_id) {
        wp_send_json_success(array());
    }

    $terms = mc_get_models_for_brand($brand_id);
    $result = array();
    foreach ($terms as $t) {
        $result[] = array('id' => $t->term_id, 'name' => $t->name);
    }
    wp_send_json_success($result);
}
add_action('wp_ajax_mc_get_models', 'mc_ajax_get_models');
add_action('wp_ajax_nopriv_mc_get_models', 'mc_ajax_get_models');

// ============================================
// LEGAL PAGES AUTO-PROVISIONING & SEO META
// ============================================
function mc_find_existing_legal_page($slug, $template) {
    $by_path = get_page_by_path($slug, OBJECT, 'page');
    if ($by_path && $by_path->post_status !== 'trash') {
        return $by_path;
    }

    $by_template = get_posts(array(
        'post_type'      => 'page',
        'post_status'    => array('publish', 'draft', 'pending', 'private'),
        'meta_key'       => '_wp_page_template',
        'meta_value'     => $template,
        'posts_per_page' => 1,
        'no_found_rows'  => true,
    ));

    return !empty($by_template) ? $by_template[0] : null;
}

function mc_ensure_legal_pages() {
    if (get_option('mc_legal_pages_version') === '1.0') {
        return;
    }

    $raw_addr  = trim((string) mc_get_setting('address'));
    $raw_email = trim((string) mc_get_setting('contact_email'));
    $raw_phone = trim((string) mc_get_setting('contact_phone'));

    if ($raw_addr !== '') {
        $addr_lower = function_exists('mb_strtolower') ? mb_strtolower($raw_addr, 'UTF-8') : strtolower($raw_addr);
        if (strpos($addr_lower, 'maroc') !== false) {
            $addr_text = $raw_addr . '.';
        } elseif (strpos($addr_lower, 'casablanca') !== false) {
            $addr_text = $raw_addr . ' – Maroc.';
        } else {
            $addr_text = $raw_addr . ', Casablanca – Maroc.';
        }
    } else {
        $addr_text = '[Adresse professionnelle], Casablanca – Maroc.';
    }

    $privacy_email = ($raw_email !== '' && is_email($raw_email)) ? $raw_email : '[Votre adresse e-mail]';
    $legal_email   = ($raw_email !== '' && is_email($raw_email)) ? $raw_email : '[Adresse e-mail]';
    $legal_phone   = $raw_phone !== '' ? $raw_phone : '[Numéro de téléphone]';

    $privacy_content = "<p><em>Comment nous traitons vos données personnelles.</em></p>\n"
        . "<p>MatrixCars s'engage à respecter la confidentialité des données personnelles communiquées par ses visiteurs et clients.</p>\n"
        . "<h3>Données collectées et finalité</h3>\n"
        . "<p>Les informations collectées via les formulaires de contact, de demande de renseignements ou de vente de véhicules sont utilisées uniquement pour le traitement et le suivi des demandes.</p>\n"
        . "<h3>Durée de conservation</h3>\n"
        . "<p>Les données personnelles sont conservées pendant la durée nécessaire au traitement des demandes et conformément à la législation applicable.</p>\n"
        . "<h3>Communication à des tiers</h3>\n"
        . "<p>Vos données personnelles ne sont ni vendues ni communiquées à des tiers à des fins commerciales.</p>\n"
        . "<h3>Vos droits</h3>\n"
        . "<p>Conformément à la législation marocaine relative à la protection des données personnelles, notamment la loi 09-08, vous pouvez demander l'accès, la rectification ou l'opposition au traitement de vos données dans les conditions prévues par la loi, en écrivant à :</p>\n"
        . "<p>" . esc_html($privacy_email) . "</p>";

    $legal_content = "<p><em>Informations légales relatives au site MatrixCars.</em></p>\n"
        . "<h3>Éditeur du site</h3>\n"
        . "<p>Le site MatrixCars est édité sous le nom commercial <strong>MatrixCars</strong>, spécialisé dans la présentation et la commercialisation de véhicules automobiles.</p>\n"
        . "<p>Adresse : " . esc_html($addr_text) . "</p>\n"
        . "<p>E-mail : " . esc_html($legal_email) . "</p>\n"
        . "<p>Téléphone : " . esc_html($legal_phone) . "</p>\n"
        . "<h3>Informations sur les véhicules</h3>\n"
        . "<p>Les informations relatives aux véhicules présentés sur le site sont communiquées à titre indicatif et peuvent évoluer, notamment concernant les prix, les caractéristiques et la disponibilité des véhicules.</p>\n"
        . "<h3>Propriété intellectuelle</h3>\n"
        . "<p>Les contenus, textes, visuels, éléments graphiques et identité visuelle du site MatrixCars sont protégés par les droits de propriété intellectuelle et ne peuvent être reproduits sans autorisation.</p>\n"
        . "<p>Les marques et logos des constructeurs automobiles restent la propriété de leurs détenteurs respectifs.</p>\n"
        . "<h3>Droit applicable</h3>\n"
        . "<p>Le site MatrixCars est soumis au droit marocain.</p>";

    $pages_spec = array(
        array(
            'slug'     => 'politique-confidentialite',
            'title'    => 'Politique de confidentialité',
            'template' => 'page-politique-confidentialite.php',
            'content'  => $privacy_content,
            'privacy'  => true,
        ),
        array(
            'slug'     => 'mentions-legales',
            'title'    => 'Mentions légales',
            'template' => 'page-mentions-legales.php',
            'content'  => $legal_content,
            'privacy'  => false,
        ),
    );

    $created_any = false;

    foreach ($pages_spec as $spec) {
        $existing = mc_find_existing_legal_page($spec['slug'], $spec['template']);

        if ($existing) {
            $post_id = (int) $existing->ID;
            wp_update_post(array(
                'ID'           => $post_id,
                'post_title'   => $spec['title'],
                'post_name'    => $spec['slug'],
                'post_status'  => 'publish',
                'post_content' => (trim((string) $existing->post_content) === '' || strpos($existing->post_content, 'Suggested text:') !== false)
                    ? $spec['content']
                    : $existing->post_content,
            ));
        } else {
            $post_id = wp_insert_post(array(
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'post_title'   => $spec['title'],
                'post_name'    => $spec['slug'],
                'post_content' => $spec['content'],
            ));
            $created_any = true;
        }

        if ($post_id && !is_wp_error($post_id)) {
            update_post_meta($post_id, '_wp_page_template', $spec['template']);
            if (!empty($spec['privacy'])) {
                update_option('wp_page_for_privacy_policy', $post_id);
            }
        }
    }

    if ($created_any) {
        flush_rewrite_rules(false);
    }

    update_option('mc_legal_pages_version', '1.0', true);
}
add_action('init', 'mc_ensure_legal_pages', 25);

function mc_legal_document_title($title_parts) {
    if (mc_get_current_lang() !== 'ar') {
        return $title_parts;
    }

    if (is_page_template('page-politique-confidentialite.php') || is_page('politique-confidentialite')) {
        $title_parts['title'] = mc_t('privacy');
    } elseif (is_page_template('page-mentions-legales.php') || is_page('mentions-legales')) {
        $title_parts['title'] = mc_t('legal_notice');
    }

    return $title_parts;
}
add_filter('document_title_parts', 'mc_legal_document_title');

function mc_legal_meta_description() {
    if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('SEOPRESS_VERSION')) {
        return;
    }

    $lang = mc_get_current_lang();

    if (is_page_template('page-politique-confidentialite.php') || is_page('politique-confidentialite')) {
        $desc = $lang === 'ar'
            ? 'سياسة الخصوصية لموقع MatrixCars: كيف نعالج ونحمي معطياتكم الشخصية وفقاً للقانون رقم 09-08 بالمغرب.'
            : 'Politique de confidentialité de MatrixCars : comment nous traitons et protégeons vos données personnelles conformément à la loi 09-08 au Maroc.';
        echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    } elseif (is_page_template('page-mentions-legales.php') || is_page('mentions-legales')) {
        $desc = $lang === 'ar'
            ? 'الإشعارات القانونية لموقع MatrixCars: ناشر الموقع، المعلومات الخاصة بالسيارات، الملكية الفكرية والقانون المغربي المطبق.'
            : 'Mentions légales du site MatrixCars : éditeur du site, informations sur les véhicules, propriété intellectuelle et droit marocain applicable.';
        echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    }
}
add_action('wp_head', 'mc_legal_meta_description', 2);
