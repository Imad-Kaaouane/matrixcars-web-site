<?php
if (!defined('ABSPATH')) exit;

// ============================================
// THEME SETUP
// ============================================
function mc_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption'));
    add_theme_support('custom-logo');
    add_image_size('mc_vehicle_card', 640, 400, true);
    add_image_size('mc_vehicle_large', 1280, 800, true);
    add_image_size('mc_vehicle_thumb', 200, 200, true);
    register_nav_menus(array(
        'primary' => 'Navigation principale',
        'footer'  => 'Navigation pied de page',
    ));
}
add_action('after_setup_theme', 'mc_theme_setup');

// ============================================
// FONCTIONS HELPER (LI KANOU F PLUGIN)
// ============================================
if (!function_exists('mc_get_current_lang')) {
    function mc_get_current_lang() {
        return isset($_COOKIE['mc_lang']) ? sanitize_text_field($_COOKIE['mc_lang']) : 'fr';
    }
}

if (!function_exists('mc_get_setting')) {
    function mc_get_setting($key, $default = '') {
        $options = get_option('mc_settings', array());
        return isset($options[$key]) ? $options[$key] : $default;
    }
}

if (!function_exists('mc_vehicle_price')) {
    function mc_vehicle_price($post_id) {
        $price = get_post_meta($post_id, '_mc_price', true);
        if (!$price) return '';
        return number_format($price, 0, ',', ' ') . ' DH';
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

// ============================================
// FONCTION DE TRADUCTION mc_t()
// ============================================
if (!function_exists('mc_t')) {
    function mc_t($key) {
        $strings = array(
            'home' => array('fr' => 'Accueil', 'ar' => 'الرئيسية'),
            'buy_car' => array('fr' => 'Acheter une voiture', 'ar' => 'شراء سيارة'),
            'sell_car' => array('fr' => 'Vendre votre voiture', 'ar' => 'بيع سيارتك'),
            'expertise' => array('fr' => 'Notre expertise', 'ar' => 'خبراتنا'),
            'about' => array('fr' => 'À propos', 'ar' => 'من نحن'),
            'contact' => array('fr' => 'Contact', 'ar' => 'اتصل بنا'),
            'explore_vehicles' => array('fr' => 'Explorer les véhicules', 'ar' => 'استكشف السيارات'),
            'search_placeholder' => array('fr' => 'Rechercher une marque, un modèle...', 'ar' => 'ابحث عن ماركة، موديل...'),
            'search' => array('fr' => 'Rechercher', 'ar' => 'بحث'),
            'featured' => array('fr' => 'En vedette', 'ar' => 'مميز'),
            'available' => array('fr' => 'Disponible', 'ar' => 'متاحة'),
            'reserved' => array('fr' => 'Réservée', 'ar' => 'محجوزة'),
            'sold' => array('fr' => 'Vendue', 'ar' => 'مباعة'),
            'view_details' => array('fr' => 'Voir détails', 'ar' => 'عرض التفاصيل'),
            'year' => array('fr' => 'Année', 'ar' => 'السنة'),
            'mileage' => array('fr' => 'Kilométrage', 'ar' => 'المسافة'),
            'fuel' => array('fr' => 'Carburant', 'ar' => 'الوقود'),
            'transmission' => array('fr' => 'Boîte de vitesses', 'ar' => 'ناقل الحركة'),
            'price' => array('fr' => 'Prix', 'ar' => 'الثمن'),
            'brand' => array('fr' => 'Marque', 'ar' => 'الماركة'),
            'model' => array('fr' => 'Modèle', 'ar' => 'الموديل'),
            'version' => array('fr' => 'Version', 'ar' => 'النسخة'),
            'body_type' => array('fr' => 'Carrosserie', 'ar' => 'الهيكل'),
            'city' => array('fr' => 'Ville', 'ar' => 'المدينة'),
            'color' => array('fr' => 'Couleur', 'ar' => 'اللون'),
            'engine' => array('fr' => 'Cylindrée', 'ar' => 'سعة المحرك'),
            'power' => array('fr' => 'Puissance', 'ar' => 'القوة'),
            'doors' => array('fr' => 'Portes', 'ar' => 'الأبواب'),
            'description' => array('fr' => 'Description', 'ar' => 'الوصف'),
            'specifications' => array('fr' => 'Spécifications', 'ar' => 'المواصفات'),
            'related_vehicles' => array('fr' => 'Véhicules similaires', 'ar' => 'سيارات مشابهة'),
            'filters' => array('fr' => 'Filtres', 'ar' => 'الفلاتر'),
            'apply_filters' => array('fr' => 'Appliquer', 'ar' => 'تطبيق'),
            'clear_filters' => array('fr' => 'Effacer', 'ar' => 'مسح'),
            'results_count' => array('fr' => '%d véhicules trouvés', 'ar' => '%d سيارة'),
            'sort_by' => array('fr' => 'Trier par', 'ar' => 'ترتيب حسب'),
            'newest' => array('fr' => 'Plus récents', 'ar' => 'الأحدث'),
            'oldest' => array('fr' => 'Plus anciens', 'ar' => 'الأقدم'),
            'price_low_high' => array('fr' => 'Prix croissant', 'ar' => 'السعر تصاعدي'),
            'price_high_low' => array('fr' => 'Prix décroissant', 'ar' => 'السعر تنازلي'),
            'mileage_low_high' => array('fr' => 'Kilométrage croissant', 'ar' => 'المسافة تصاعدي'),
            'no_results' => array('fr' => 'Aucun véhicule trouvé', 'ar' => 'لا توجد سيارات'),
            'contact_whatsapp' => array('fr' => 'Contacter via WhatsApp', 'ar' => 'تواصل عبر واتساب'),
            'contact_phone' => array('fr' => 'Appeler', 'ar' => 'اتصل'),
            'name' => array('fr' => 'Nom', 'ar' => 'الاسم'),
            'email' => array('fr' => 'Email', 'ar' => 'البريد الإلكتروني'),
            'phone' => array('fr' => 'Téléphone', 'ar' => 'الهاتف'),
            'message' => array('fr' => 'Message', 'ar' => 'الرسالة'),
            'subject' => array('fr' => 'Sujet', 'ar' => 'الموضوع'),
            'send' => array('fr' => 'Envoyer', 'ar' => 'إرسال'),
            'sending' => array('fr' => 'Envoi en cours...', 'ar' => 'جاري الإرسال...'),
            'success' => array('fr' => 'Succès', 'ar' => 'نجاح'),
            'error' => array('fr' => 'Erreur', 'ar' => 'خطأ'),
            'why_choose' => array('fr' => 'Pourquoi choisir MatrixCars', 'ar' => 'لماذا تختار MatrixCars'),
            'latest_vehicles' => array('fr' => 'Derniers véhicules', 'ar' => 'أحدث السيارات'),
            'all_vehicles' => array('fr' => 'Tous les véhicules', 'ar' => 'جميع السيارات'),
            'privacy' => array('fr' => 'Politique de confidentialité', 'ar' => 'سياسة الخصوصية'),
            'terms' => array('fr' => 'Conditions générales', 'ar' => 'الشروط العامة'),
            'copyright' => array('fr' => 'Tous droits réservés', 'ar' => 'جميع الحقوق محفوظة'),
            'min' => array('fr' => 'Min', 'ar' => 'الحد الأدنى'),
            'max' => array('fr' => 'Max', 'ar' => 'الحد الأقصى'),
            'km' => array('fr' => 'km', 'ar' => 'كم'),
            'dh' => array('fr' => 'DH', 'ar' => 'درهم'),
            'manual' => array('fr' => 'Manuelle', 'ar' => 'عادي'),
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
            'choose_option' => array('fr' => '-- Choisissez une option --', 'ar' => '-- اختر خياراً --'),
            'sub_catalog' => array('fr' => 'Un véhicule du catalogue', 'ar' => 'سيارة من الكتالوج'),
            'sub_sell' => array('fr' => 'Vendre mon véhicule', 'ar' => 'بيع سيارتي'),
            'sub_search' => array('fr' => 'Lancer une recherche', 'ar' => 'إطلاق بحث'),
            'sub_expertise' => array('fr' => 'L\'expertise 130 points', 'ar' => 'فحص 130 نقطة'),
            'sub_other' => array('fr' => 'Autre', 'ar' => 'أخرى'),
            'search_for_me_title' => array('fr' => 'Vous ne trouvez pas votre voiture ?', 'ar' => 'لم تجد سيارتك؟'),
            'search_for_me_desc' => array('fr' => 'Notre catalogue ne montre que des véhicules réellement disponibles. Dites-nous ce que vous cherchez : nous partons le trouver pour vous, et nous l’inspectons avant de vous le présenter.', 'ar' => 'كتالوجنا يعرض فقط السيارات المتاحة فعلياً. أخبرنا بما تبحث عنه: سنذهب للعثور عليه لك، ونفحصه قبل أن نقدمه لك.'),
            'search_for_me_btn' => array('fr' => 'Recherchez-moi une voiture', 'ar' => 'ابحث لي عن سيارة'),
            'search_page_title' => array('fr' => 'Recherche personnalisée', 'ar' => 'بحث مخصص'),
            'search_page_subtitle' => array('fr' => 'Dites-nous ce que vous cherchez — nous partons le trouver pour vous.', 'ar' => 'أخبرنا بما تبحث عنه — سنذهب للعثور عليه لك.'),
            'search_feature_1' => array('fr' => 'Notre réseau se met en marche', 'ar' => 'شبكتنا تتحرك'),
            'search_feature_1_desc' => array('fr' => 'Vendeurs particuliers et professionnels, partout au Maroc.', 'ar' => 'بائعون خواص ومحترفون في جميع أنحاء المغرب.'),
            'search_feature_2' => array('fr' => 'Même niveau d’exigence', 'ar' => 'نفس مستوى المتطلبات'),
            'search_feature_2_desc' => array('fr' => 'Le véhicule trouvé passe le même contrôle que ceux du catalogue. Sans exception.', 'ar' => 'السيارة المكتشفة تخضع لنفس الفحص الموجود في الكتالوج. بدون استثناء.'),
            'search_feature_3' => array('fr' => 'Aucun engagement', 'ar' => 'بدون التزام'),
            'search_feature_3_desc' => array('fr' => 'Lancer une recherche est gratuit, et vous restez libre de dire non.', 'ar' => 'إطلاق البحث مجاني، وأنت حر في الرفض.'),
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
            'expertise_hero_title' => array('fr' => '130 points de contrôle, six grands axes d\'expertise, zéro mauvaise surprise.', 'ar' => '130 نقطة فحص، ستة محاور خبرة، صفر مفاجآت سيئة.'),
            'expertise_hero_desc' => array('fr' => 'La confiance ne se décrète pas, elle se vérifie. Avant d\'être mis en vente, chaque véhicule expertisé passe entre les mains de nos techniciens pour une inspection complète de 130 points de contrôle, regroupés en six axes.', 'ar' => 'الثقة لا تُفرض، بل تُثبت. قبل طرحه للبيع، كل سيارة تخضع للفحص تمر بين أيدي تقنينا لفحص شامل من 130 نقطة، مقسمة إلى ستة محاور.'),
            'expertise_axis_01' => array('fr' => 'Mécanique', 'ar' => 'الميكانيك'),
            'expertise_axis_01_desc' => array('fr' => 'Moteur, boîte de vitesses, embrayage, transmission, niveaux, fuites et bruits anormaux. Essai routier systématique.', 'ar' => 'المحرك، ناقل الحركة، القابض، الإرسال، المستويات، التسريبات والضوضاء غير العادية. اختبار قيادة منهجي.'),
            'expertise_axis_02' => array('fr' => 'Carrosserie', 'ar' => 'الهيكل'),
            'expertise_axis_02_desc' => array('fr' => 'État des tôles, alignement des ouvrants, jeux, traces de choc, reprises de peinture et mesure d\'épaisseur.', 'ar' => 'حالة الصفائح، محاذاة الفتحات، الفجوات، آثار الصدمات، إعادة الطلاء وقياس السماكة.'),
            'expertise_axis_03' => array('fr' => 'Freinage', 'ar' => 'الفرامل'),
            'expertise_axis_03_desc' => array('fr' => 'Plaquettes, disques, circuit hydraulique, frein de stationnement et efficacité réelle mesurée à l\'essai.', 'ar' => 'الوسادات، الأقراص، الدائرة الهيدروليكية، فرامل الانتظار والفعالية الحقيقية المقاسة في الاختبار.'),
            'expertise_axis_04' => array('fr' => 'Pneumatiques', 'ar' => 'الإطارات'),
            'expertise_axis_04_desc' => array('fr' => 'Usure, âge, pression, homogénéité des quatre pneus et état de la roue de secours.', 'ar' => 'التآكل، العمر، الضغط، تجانس الإطارات الأربعة وحالة العجلة الاحتياطية.'),
            'expertise_axis_05' => array('fr' => 'Habitacle', 'ar' => 'المقصورة'),
            'expertise_axis_05_desc' => array('fr' => 'Sièges, garnitures, climatisation, vitres, sécurité enfants et tous les équipements de confort annoncés.', 'ar' => 'المقاعد، التنجيد، التكييف، النوافذ، أمان الأطفال وجميع معدات الراحة المعلنة.'),
            'expertise_axis_06' => array('fr' => 'Électronique et diagnostic', 'ar' => 'الإلكترونيات والتشخيص'),
            'expertise_axis_06_desc' => array('fr' => 'Lecture des codes défaut à la valise, capteurs, aides à la conduite, éclairage et multimédia.', 'ar' => 'قراءة رموز الأعطال بالجهاز، أجهزة الاستشعار، مساعدات القيادة، الإضاءة والوسائط المتعددة.'),
            'expertise_rating_title' => array('fr' => 'Comment lire les notes', 'ar' => 'كيفية قراءة التقييمات'),
            'expertise_rating_desc' => array('fr' => 'Chaque axe reçoit une note sur 5, reportée directement sur la fiche du véhicule, avec une note globale. Vous savez ce que vaut la voiture avant même de vous déplacer.', 'ar' => 'كل محور يحصل على تقييم من 5، يُدرج مباشرة في بطاقة السيارة، مع تقييم عام. تعرف قيمة السيارة قبل حتى أن تتحرك.'),
            'expertise_rating_5' => array('fr' => 'État neuf ou quasi neuf — rien à prévoir.', 'ar' => 'حالة جديدة أو شبه جديدة — لا شيء متوقع.'),
            'expertise_rating_4' => array('fr' => 'Très bon état — usure normale pour l\'âge et le kilométrage.', 'ar' => 'حالة جيدة جداً — تآكل طبيعي للعمر والمسافة.'),
            'expertise_rating_3' => array('fr' => 'Bon état — un entretien à prévoir à court terme, annoncé sur la fiche.', 'ar' => 'حالة جيدة — صيانة متوقعة قريباً، معلنة في البطاقة.'),
            'expertise_rating_2' => array('fr' => 'État moyen — intervention nécessaire, répercutée dans le prix.', 'ar' => 'حالة متوسطة — تدخل ضروري، منعكس في السعر.'),
            'expertise_rating_1' => array('fr' => 'En dessous de nos critères — le véhicule ne rejoint pas le catalogue.', 'ar' => 'أقل من معاييرنا — السيارة لا تنضم إلى الكتالوج.'),
            'expertise_note' => array('fr' => 'Nous ne publions pas la liste des 130 points un par un : elle n\'apprendrait rien à personne. Ce qui compte pour vous, c\'est le résultat par grande catégorie — clair, lisible, sans jargon, et honnête y compris quand il est moyen.', 'ar' => 'نحن لا ننشر قائمة الـ 130 نقطة واحدة تلو الأخرى: لن تعلم أحداً شيئاً. ما يهمك هو النتيجة حسب الفئة الكبيرة — واضح، قابل للقراءة، بدون مصطلحات تقنية، وصادق حتى عندما يكون متوسطاً.'),
            'expertise_cta' => array('fr' => 'Voir les véhicules expertisés', 'ar' => 'شاهد السيارات المفحوصة'),
            'expertise_section_title' => array('fr' => 'Expertiser un véhicule — 130 points de contrôle', 'ar' => 'فحص السيارة — 130 نقطة تحكم'),
            'expertise_section_desc' => array('fr' => 'Mécanique, carrosserie, freinage, pneumatiques, habitacle, électronique : chaque véhicule expertisé est passé au crible sur six axes, et la note obtenue est affichée sur l’annonce.', 'ar' => 'الميكانيك، الهيكل، الفرملة، الإطارات، المقصورة، الإلكترونيات: كل سيارة مفحوصة تمر عبر ستة محاور، والتنقيط المحصل عليه يظهر مباشرة في الإعلان.'),
            'expertise_section_link' => array('fr' => 'En savoir plus', 'ar' => 'اعرف المزيد'),
        );
        $lang = mc_get_current_lang();
        if (isset($strings[$key][$lang])) return $strings[$key][$lang];
        return isset($strings[$key]['fr']) ? $strings[$key]['fr'] : $key;
    }
}

// ============================================
// ENQUEUE CSS/JS
// ============================================
function mc_enqueue_assets() {
    wp_enqueue_style('mc-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap', array(), null);
    wp_enqueue_style('mc-main', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0.0');
    
    if (mc_get_current_lang() === 'ar') {
        wp_enqueue_style('mc-rtl', get_template_directory_uri() . '/assets/css/rtl.css', array(), '1.0.0');
    }
    
    wp_enqueue_script('mc-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true);
    
    wp_localize_script('mc-main', 'mcData', array(
        'ajaxUrl'  => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('mc_main_nonce'),
        'lang'     => mc_get_current_lang(),
        'themeUrl' => get_template_directory_uri(),
    ));
    
    if (is_page_template('page-vehicles.php') || is_post_type_archive('mc_vehicle') || is_tax()) {
        wp_enqueue_script('mc-filters', get_template_directory_uri() . '/assets/js/filters.js', array('jquery'), '1.0.0', true);
    }
    
    if (is_singular('mc_vehicle')) {
        wp_enqueue_script('mc-gallery', get_template_directory_uri() . '/assets/js/gallery.js', array(), '1.0.0', true);
    }
    
    if (is_page_template('page-sell-your-car.php')) {
        wp_enqueue_script('mc-submission', get_template_directory_uri() . '/assets/js/submission.js', array('jquery'), '1.0.0', true);
    }
}
add_action('wp_enqueue_scripts', 'mc_enqueue_assets');

// ============================================
// BODY CLASS POUR LANGUE
// ============================================
function mc_body_class($classes) {
    $classes[] = 'lang-' . mc_get_current_lang();
    return $classes;
}
add_filter('body_class', 'mc_body_class');

// ============================================
// ICONES SVG
// ============================================
function mc_icon($name) {
    $icons = array(
        'search' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>',
        'calendar' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>',
        'gauge' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m12 14 4-4M3.34 19a10 10 0 1 1 17.32 0"/></svg>',
        'fuel' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18M3 22h12M15 10h2a2 2 0 0 1 2 2v3M7 8h4"/></svg>',
        'gear' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
        'location' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
        'phone' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
        'mail' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
        'whatsapp' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>',
        'arrow-right' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>',
        'arrow-left' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>',
        'chevron-left' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>',
        'chevron-right' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>',
        'shield' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
        'check' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>',
        'star' => '<svg viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
        'upload' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>',
        'x' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
        'menu' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',
        'filter' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>',
        'car' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 16H9m10 0h3v-3.15a1 1 0 0 0-.84-.99L16 11l-2.7-3.6a1 1 0 0 0-.8-.4H5.24a2 2 0 0 0-1.8 1.1l-.8 1.63A6 6 0 0 0 2 12.42V16h2"/><circle cx="6.5" cy="16.5" r="2.5"/><circle cx="16.5" cy="16.5" r="2.5"/></svg>',
    );
    return isset($icons[$name]) ? $icons[$name] : '';
}

// ============================================
// FORMAT NUMBER
// ============================================
function mc_format_number($num) {
    return number_format($num, 0, ',', ' ');
}

// ============================================
// VEHICULES REQUÊTES
// ============================================
function mc_get_featured_vehicles($count = 6) {
    return get_posts(array(
        'post_type' => 'mc_vehicle',
        'posts_per_page' => $count,
        'meta_query' => array(
            array('key' => '_mc_featured', 'value' => '1'),
        ),
    ));
}

function mc_get_latest_vehicles($count = 6) {
    return get_posts(array(
        'post_type' => 'mc_vehicle',
        'posts_per_page' => $count,
        'orderby' => 'date',
        'order' => 'DESC',
    ));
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

function mc_get_term_name($post_id, $taxonomy) {
    $terms = get_the_terms($post_id, $taxonomy);
    if (is_wp_error($terms) || empty($terms)) return '';
    return $terms[0]->name;
}

function mc_get_related_vehicles($post_id, $count = 3) {
    return get_posts(array(
        'post_type' => 'mc_vehicle',
        'posts_per_page' => $count,
        'post__not_in' => array($post_id),
        'orderby' => 'rand',
    ));
}

function mc_build_vehicle_query($args = array()) {
    $query = array(
        'post_type' => 'mc_vehicle',
        'posts_per_page' => isset($args['per_page']) ? $args['per_page'] : 12,
        'paged' => isset($args['paged']) ? $args['paged'] : 1,
        'post_status' => 'publish',
    );
    
    if (!empty($args['s'])) {
        $query['s'] = sanitize_text_field($args['s']);
    }
    
    $tax_query = array();
    if (!empty($args['brand'])) $tax_query[] = array('taxonomy' => 'mc_brand', 'terms' => intval($args['brand']));
    if (!empty($args['model'])) $tax_query[] = array('taxonomy' => 'mc_model', 'terms' => intval($args['model']));
    if (!empty($args['body_type'])) $tax_query[] = array('taxonomy' => 'mc_body_type', 'terms' => intval($args['body_type']));
    if (!empty($args['fuel'])) $tax_query[] = array('taxonomy' => 'mc_fuel_type', 'terms' => intval($args['fuel']));
    if (!empty($args['transmission'])) $tax_query[] = array('taxonomy' => 'mc_transmission', 'terms' => intval($args['transmission']));
    if (!empty($args['city'])) $tax_query[] = array('taxonomy' => 'mc_city', 'terms' => intval($args['city']));
    
    if (!empty($tax_query)) {
        $tax_query['relation'] = 'AND';
        $query['tax_query'] = $tax_query;
    }
    
    // Tri
    $sort = isset($args['sort']) ? $args['sort'] : 'newest';
    switch ($sort) {
        case 'oldest':
            $query['orderby'] = 'date';
            $query['order'] = 'ASC';
            break;
        case 'price_asc':
            $query['meta_key'] = '_mc_price';
            $query['orderby'] = 'meta_value_num';
            $query['order'] = 'ASC';
            break;
        case 'price_desc':
            $query['meta_key'] = '_mc_price';
            $query['orderby'] = 'meta_value_num';
            $query['order'] = 'DESC';
            break;
        default:
            $query['orderby'] = 'date';
            $query['order'] = 'DESC';
    }
    
    return $query;
}

// ============================================
// AJAX HANDLERS
// ============================================
function mc_ajax_set_lang() {
    $lang = isset($_POST['lang']) ? sanitize_text_field($_POST['lang']) : 'fr';
    if (!in_array($lang, array('fr', 'ar'))) $lang = 'fr';
    setcookie('mc_lang', $lang, time() + 365*24*60*60, COOKIEPATH, COOKIE_DOMAIN);
    wp_send_json_success();
}
add_action('wp_ajax_mc_set_lang', 'mc_ajax_set_lang');
add_action('wp_ajax_nopriv_mc_set_lang', 'mc_ajax_set_lang');

function mc_ajax_contact_form() {
    $name    = isset($_POST['name']) ? sanitize_text_field($_POST['name']) : '';
    $email   = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';
    $phone   = isset($_POST['phone']) ? sanitize_text_field($_POST['phone']) : '';
    $subject = isset($_POST['subject']) ? sanitize_text_field($_POST['subject']) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field($_POST['message']) : '';
    
    // Validation: nom, téléphone et message sont obligatoires
    if (empty($name) || empty($phone) || empty($message)) {
        wp_send_json_error(array('message' => mc_get_current_lang() === 'ar' ? 'يرجى ملء جميع الحقول المطلوبة' : 'Veuillez remplir tous les champs obligatoires.'));
    }
    
    if (empty($subject)) {
        wp_send_json_error(array('message' => mc_get_current_lang() === 'ar' ? 'يرجى اختيار موضوع' : 'Veuillez sélectionner un sujet.'));
    }
    
    // Validation email si rempli
    if (!empty($email) && !is_email($email)) {
        wp_send_json_error(array('message' => mc_get_current_lang() === 'ar' ? 'البريد الإلكتروني غير صالح' : 'Format d\'email invalide.'));
    }
    
    // Utiliser mc_t() pour avoir le sujet dans la bonne langue automatiquement !
    $subject_label = mc_t($subject); 
    
    $to = mc_get_setting('contact_email', get_option('admin_email'));
    $subj = '[MatrixCars] ' . $subject_label;
    
    $body = (mc_get_current_lang() === 'ar') ? 
        "الاسم: $name\nالهاتف: $phone\n" . (!empty($email) ? "البريد الإلكتروني: $email\n" : "البريد الإلكتروني: غير متوفر\n") . "\nالموضوع: $subject_label\n\nالرسالة:\n$message" :
        "Nom: $name\nTéléphone: $phone\n" . (!empty($email) ? "Email: $email\n" : "Email: Non fourni\n") . "\nSujet: $subject_label\n\nMessage:\n$message";
        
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

// Hooks (vérifie qu'ils ne sont présents qu'une seule fois dans tout le fichier)
if (!has_action('wp_ajax_mc_contact_form', 'mc_ajax_contact_form')) {
    add_action('wp_ajax_mc_contact_form', 'mc_ajax_contact_form');
}
if (!has_action('wp_ajax_nopriv_mc_contact_form', 'mc_ajax_contact_form')) {
    add_action('wp_ajax_nopriv_mc_contact_form', 'mc_ajax_contact_form');
}

function mc_ajax_get_models() {
    $brand_id = isset($_POST['brand_id']) ? intval($_POST['brand_id']) : 0;
    if (!$brand_id) wp_send_json_success(array());
    
    $terms = get_terms(array(
        'taxonomy' => 'mc_model',
        'hide_empty' => false,
    ));
    
    $result = array();
    if (!is_wp_error($terms)) {
        foreach ($terms as $t) {
            $result[] = array('id' => $t->term_id, 'name' => $t->name);
        }
    }
    wp_send_json_success($result);
}
add_action('wp_ajax_mc_get_models', 'mc_ajax_get_models');
add_action('wp_ajax_nopriv_mc_get_models', 'mc_ajax_get_models');