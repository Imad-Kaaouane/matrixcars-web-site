<?php
if (!defined('ABSPATH')) exit;

class MC_Translations {
    private static $strings = [];

    public static function init() {
        self::$strings = [
            'home' => ['fr' => 'Accueil', 'ar' => 'الرئيسية'],
            'buy_car' => ['fr' => 'Acheter une voiture', 'ar' => 'شراء سيارة'],
            'sell_car' => ['fr' => 'Vendre votre voiture', 'ar' => 'بيع سيارتك'],
            'expertise' => ['fr' => 'Notre expertise', 'ar' => 'خبراتنا'],
            'about' => ['fr' => 'À propos', 'ar' => 'من نحن'],
            'contact' => ['fr' => 'Contact', 'ar' => 'اتصل بنا'],
            'explore_vehicles' => ['fr' => 'Explorer les véhicules', 'ar' => 'استكشف السيارات'],
            'search_placeholder' => ['fr' => 'Rechercher une marque, un modèle...', 'ar' => 'ابحث عن ماركة، موديل...'],
            'search' => ['fr' => 'Rechercher', 'ar' => 'بحث'],
            'featured' => ['fr' => 'En vedette', 'ar' => 'مميز'],
            'available' => ['fr' => 'Disponible', 'ar' => 'متاحة'],
            'reserved' => ['fr' => 'Réservée', 'ar' => 'محجوزة'],
            'sold' => ['fr' => 'Vendue', 'ar' => 'مباعة'],
            'view_details' => ['fr' => 'Voir détails', 'ar' => 'عرض التفاصيل'],
            'year' => ['fr' => 'Année', 'ar' => 'السنة'],
            'mileage' => ['fr' => 'Kilométrage', 'ar' => 'المسافة'],
            'fuel' => ['fr' => 'Carburant', 'ar' => 'الوقود'],
            'transmission' => ['fr' => 'Transmission', 'ar' => 'ناقل الحركة'],
            'price' => ['fr' => 'Prix', 'ar' => 'الثمن'],
            'brand' => ['fr' => 'Marque', 'ar' => 'الماركة'],
            'model' => ['fr' => 'Modèle', 'ar' => 'الموديل'],
            'version' => ['fr' => 'Version', 'ar' => 'النسخة'],
            'body_type' => ['fr' => 'Carrosserie', 'ar' => 'الهيكل'],
            'city' => ['fr' => 'Ville', 'ar' => 'المدينة'],
            'color' => ['fr' => 'Couleur', 'ar' => 'اللون'],
            'engine' => ['fr' => 'Cylindrée', 'ar' => 'سعة المحرك'],
            'power' => ['fr' => 'Puissance', 'ar' => 'القوة'],
            'doors' => ['fr' => 'Portes', 'ar' => 'الأبواب'],
            'description' => ['fr' => 'Description', 'ar' => 'الوصف'],
            'specifications' => ['fr' => 'Spécifications', 'ar' => 'المواصفات'],
            'related_vehicles' => ['fr' => 'Véhicules similaires', 'ar' => 'سيارات مشابهة'],
            'filters' => ['fr' => 'Filtres', 'ar' => 'الفلاتر'],
            'apply_filters' => ['fr' => 'Appliquer', 'ar' => 'تطبيق'],
            'clear_filters' => ['fr' => 'Effacer', 'ar' => 'مسح'],
            'results_count' => ['fr' => '%d véhicules trouvés', 'ar' => '%d سيارة'],
            'sort_by' => ['fr' => 'Trier par', 'ar' => 'ترتيب حسب'],
            'newest' => ['fr' => 'Plus récents', 'ar' => 'الأحدث'],
            'oldest' => ['fr' => 'Plus anciens', 'ar' => 'الأقدم'],
            'price_low_high' => ['fr' => 'Prix croissant', 'ar' => 'السعر تصاعدي'],
            'price_high_low' => ['fr' => 'Prix décroissant', 'ar' => 'السعر تنازلي'],
            'mileage_low_high' => ['fr' => 'Kilométrage croissant', 'ar' => 'المسافة تصاعدي'],
            'no_results' => ['fr' => 'Aucun véhicule ne correspond à votre recherche', 'ar' => 'لا توجد سيارات مطابقة'],
            'contact_whatsapp' => ['fr' => 'Contacter via WhatsApp', 'ar' => 'تواصل عبر واتساب'],
            'contact_phone' => ['fr' => 'Appeler', 'ar' => 'اتصل'],
            'name' => ['fr' => 'Nom', 'ar' => 'الاسم'],
            'email' => ['fr' => 'Email', 'ar' => 'البريد الإلكتروني'],
            'phone' => ['fr' => 'Téléphone', 'ar' => 'الهاتف'],
            'message' => ['fr' => 'Message', 'ar' => 'الرسالة'],
            'subject' => ['fr' => 'Sujet', 'ar' => 'الموضوع'],
            'send' => ['fr' => 'Envoyer', 'ar' => 'إرسال'],
            'sending' => ['fr' => 'Envoi en cours...', 'ar' => 'جاري الإرسال...'],
            'success' => ['fr' => 'Succès', 'ar' => 'نجاح'],
            'error' => ['fr' => 'Erreur', 'ar' => 'خطأ'],
            'why_choose' => ['fr' => 'Pourquoi choisir MatrixCars', 'ar' => 'لماذا تختار MatrixCars'],
            'latest_vehicles' => ['fr' => 'Derniers véhicules', 'ar' => 'أحدث السيارات'],
            'all_vehicles' => ['fr' => 'Tous les véhicules', 'ar' => 'جميع السيارات'],
            'privacy' => ['fr' => 'Politique de confidentialité', 'ar' => 'سياسة الخصوصية'],
            'terms' => ['fr' => 'Conditions générales', 'ar' => 'الشروط العامة'],
            'copyright' => ['fr' => 'Tous droits réservés', 'ar' => 'جميع الحقوق محفوظة'],
            'from' => ['fr' => 'De', 'ar' => 'من'],
            'to' => ['fr' => 'À', 'ar' => 'إلى'],
            'min' => ['fr' => 'Min', 'ar' => 'الحد الأدنى'],
            'max' => ['fr' => 'Max', 'ar' => 'الحد الأقصى'],
            'km' => ['fr' => 'km', 'ar' => 'كم'],
            'dh' => ['fr' => 'DH', 'ar' => 'درهم'],
            'manual' => ['fr' => 'Manuelle', 'ar' => 'عادي'],
            'automatic' => ['fr' => 'Automatique', 'ar' => 'أوتوماتيك'],
            'petrol' => ['fr' => 'Essence', 'ar' => 'بنزين'],
            'diesel' => ['fr' => 'Diesel', 'ar' => 'غازوال'],
            'hybrid' => ['fr' => 'Hybride', 'ar' => 'هجين'],
            'electric' => ['fr' => 'Électrique', 'ar' => 'كهربائية'],
            'sedan' => ['fr' => 'Berline', 'ar' => 'سيدان'],
            'suv' => ['fr' => 'SUV', 'ar' => 'SUV'],
            'hatchback' => ['fr' => 'Citadine', 'ar' => 'هاتشباك'],
            'coupe' => ['fr' => 'Coupé', 'ar' => 'كوبيه'],
            'convertible' => ['fr' => 'Cabriolet', 'ar' => 'مكشوفة'],
            'wagon' => ['fr' => 'Break', 'ar' => 'ستيشن'],
            'pickup' => ['fr' => 'Pick-up', 'ar' => 'بيك أب'],
            'van' => ['fr' => 'Fourgon', 'ar' => 'فان'],
        ];
    }

    public static function get($key) {
        $lang = mc_get_current_lang();
        if (isset(self::$strings[$key][$lang])) {
            return self::$strings[$key][$lang];
        }
        return isset(self::$strings[$key]['fr']) ? self::$strings[$key]['fr'] : $key;
    }
}

function mc_t($key) {
    return MC_Translations::get($key);
}