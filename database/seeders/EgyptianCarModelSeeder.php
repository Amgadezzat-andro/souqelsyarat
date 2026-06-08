<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;
use App\Models\CarModel;

class EgyptianCarModelSeeder extends Seeder
{
    public function run(): void
    {
        $models = [
            // Toyota Models
            'Toyota' => [
                ['name' => 'Corolla', 'name_ar' => 'كورولا'],
                ['name' => 'Camry', 'name_ar' => 'كامري'],
                ['name' => 'RAV4', 'name_ar' => 'راف فور'],
                ['name' => 'Land Cruiser', 'name_ar' => 'لاند كروزر'],
                ['name' => 'Prado', 'name_ar' => 'برادو'],
                ['name' => 'Hilux', 'name_ar' => 'هايلكس'],
                ['name' => 'Fortuner', 'name_ar' => 'فورتشنر'],
                ['name' => 'Yaris', 'name_ar' => 'يارس'],
                ['name' => 'Avalon', 'name_ar' => 'أفالون'],
                ['name' => 'Highlander', 'name_ar' => 'هايلاندر'],
                ['name' => 'Sienna', 'name_ar' => 'سيينا'],
                ['name' => 'Prius', 'name_ar' => 'بريوس'],
            ],
            
            // Nissan Models
            'Nissan' => [
                ['name' => 'Sunny', 'name_ar' => 'صني'],
                ['name' => 'Sentra', 'name_ar' => 'سنترا'],
                ['name' => 'Altima', 'name_ar' => 'ألتيما'],
                ['name' => 'Maxima', 'name_ar' => 'ماكسيما'],
                ['name' => 'Patrol', 'name_ar' => 'باترول'],
                ['name' => 'X-Trail', 'name_ar' => 'إكس تريل'],
                ['name' => 'Qashqai', 'name_ar' => 'كاشكاي'],
                ['name' => 'Juke', 'name_ar' => 'جوك'],
                ['name' => 'Murano', 'name_ar' => 'مورانو'],
                ['name' => 'Pathfinder', 'name_ar' => 'باث فايندر'],
                ['name' => 'Navara', 'name_ar' => 'نافارا'],
                ['name' => 'Frontier', 'name_ar' => 'فرونتير'],
            ],
            
            // Hyundai Models
            'Hyundai' => [
                ['name' => 'Elantra', 'name_ar' => 'إلنترا'],
                ['name' => 'Sonata', 'name_ar' => 'سوناتا'],
                ['name' => 'Accent', 'name_ar' => 'أكسنت'],
                ['name' => 'Tucson', 'name_ar' => 'توسان'],
                ['name' => 'Santa Fe', 'name_ar' => 'سانتا في'],
                ['name' => 'Palisade', 'name_ar' => 'باليسيد'],
                ['name' => 'Kona', 'name_ar' => 'كونا'],
                ['name' => 'Venue', 'name_ar' => 'فينيو'],
                ['name' => 'Creta', 'name_ar' => 'كريتا'],
                ['name' => 'i10', 'name_ar' => 'آي 10'],
                ['name' => 'i20', 'name_ar' => 'آي 20'],
                ['name' => 'i30', 'name_ar' => 'آي 30'],
            ],
            
            // Kia Models
            'Kia' => [
                ['name' => 'Cerato', 'name_ar' => 'سيراتو'],
                ['name' => 'Optima', 'name_ar' => 'أوبتيما'],
                ['name' => 'Sportage', 'name_ar' => 'سبورتاج'],
                ['name' => 'Sorento', 'name_ar' => 'سورينتو'],
                ['name' => 'Telluride', 'name_ar' => 'تيلورايد'],
                ['name' => 'Seltos', 'name_ar' => 'سلتوس'],
                ['name' => 'Soul', 'name_ar' => 'سول'],
                ['name' => 'Forte', 'name_ar' => 'فورتي'],
                ['name' => 'Rio', 'name_ar' => 'ريو'],
                ['name' => 'Stinger', 'name_ar' => 'ستينجر'],
                ['name' => 'Carnival', 'name_ar' => 'كارنيفال'],
                ['name' => 'Niro', 'name_ar' => 'نيرو'],
            ],
            
            // Honda Models
            'Honda' => [
                ['name' => 'Civic', 'name_ar' => 'سيفيك'],
                ['name' => 'Accord', 'name_ar' => 'أكورد'],
                ['name' => 'CR-V', 'name_ar' => 'سي آر في'],
                ['name' => 'Pilot', 'name_ar' => 'بايلوت'],
                ['name' => 'Passport', 'name_ar' => 'باسبورت'],
                ['name' => 'HR-V', 'name_ar' => 'إتش آر في'],
                ['name' => 'Fit', 'name_ar' => 'فيت'],
                ['name' => 'Insight', 'name_ar' => 'إنسايت'],
                ['name' => 'Ridgeline', 'name_ar' => 'ريدج لاين'],
                ['name' => 'Odyssey', 'name_ar' => 'أوديسي'],
            ],
            
            // Mitsubishi Models
            'Mitsubishi' => [
                ['name' => 'Lancer', 'name_ar' => 'لانسر'],
                ['name' => 'Outlander', 'name_ar' => 'أوتلاندر'],
                ['name' => 'Eclipse Cross', 'name_ar' => 'إكليبس كروس'],
                ['name' => 'ASX', 'name_ar' => 'إيه إس إكس'],
                ['name' => 'Pajero', 'name_ar' => 'باجيرو'],
                ['name' => 'Montero', 'name_ar' => 'مونتيرو'],
                ['name' => 'L200', 'name_ar' => 'إل 200'],
                ['name' => 'Triton', 'name_ar' => 'تريتون'],
                ['name' => 'Mirage', 'name_ar' => 'ميراج'],
                ['name' => 'Attrage', 'name_ar' => 'أتراج'],
            ],
            
            // BMW Models
            'BMW' => [
                ['name' => '3 Series', 'name_ar' => 'سيريز 3'],
                ['name' => '5 Series', 'name_ar' => 'سيريز 5'],
                ['name' => '7 Series', 'name_ar' => 'سيريز 7'],
                ['name' => 'X1', 'name_ar' => 'إكس 1'],
                ['name' => 'X3', 'name_ar' => 'إكس 3'],
                ['name' => 'X5', 'name_ar' => 'إكس 5'],
                ['name' => 'X7', 'name_ar' => 'إكس 7'],
                ['name' => 'Z4', 'name_ar' => 'زد 4'],
                ['name' => 'i3', 'name_ar' => 'آي 3'],
                ['name' => 'i8', 'name_ar' => 'آي 8'],
            ],
            
            // Mercedes-Benz Models
            'Mercedes-Benz' => [
                ['name' => 'C-Class', 'name_ar' => 'فئة سي'],
                ['name' => 'E-Class', 'name_ar' => 'فئة إي'],
                ['name' => 'S-Class', 'name_ar' => 'فئة إس'],
                ['name' => 'A-Class', 'name_ar' => 'فئة إيه'],
                ['name' => 'GLA', 'name_ar' => 'جي إل إيه'],
                ['name' => 'GLC', 'name_ar' => 'جي إل سي'],
                ['name' => 'GLE', 'name_ar' => 'جي إل إي'],
                ['name' => 'GLS', 'name_ar' => 'جي إل إس'],
                ['name' => 'G-Class', 'name_ar' => 'فئة جي'],
                ['name' => 'CLA', 'name_ar' => 'سي إل إيه'],
                ['name' => 'CLS', 'name_ar' => 'سي إل إس'],
                ['name' => 'AMG GT', 'name_ar' => 'إيه إم جي جي تي'],
            ],
            
            // Volkswagen Models
            'Volkswagen' => [
                ['name' => 'Golf', 'name_ar' => 'جولف'],
                ['name' => 'Jetta', 'name_ar' => 'جيتا'],
                ['name' => 'Passat', 'name_ar' => 'باسات'],
                ['name' => 'Tiguan', 'name_ar' => 'تيجوان'],
                ['name' => 'Atlas', 'name_ar' => 'أطلس'],
                ['name' => 'Arteon', 'name_ar' => 'أرتيون'],
                ['name' => 'Polo', 'name_ar' => 'بولو'],
                ['name' => 'Beetle', 'name_ar' => 'بيتل'],
                ['name' => 'CC', 'name_ar' => 'سي سي'],
                ['name' => 'Touareg', 'name_ar' => 'توارق'],
            ],
            
            // Peugeot Models
            'Peugeot' => [
                ['name' => '208', 'name_ar' => '208'],
                ['name' => '308', 'name_ar' => '308'],
                ['name' => '508', 'name_ar' => '508'],
                ['name' => '2008', 'name_ar' => '2008'],
                ['name' => '3008', 'name_ar' => '3008'],
                ['name' => '5008', 'name_ar' => '5008'],
                ['name' => 'Partner', 'name_ar' => 'بارتنر'],
                ['name' => 'Expert', 'name_ar' => 'إكسبيرت'],
                ['name' => 'Boxer', 'name_ar' => 'بوكسر'],
                ['name' => 'Traveller', 'name_ar' => 'ترافيلر'],
            ],
            
            // Renault Models
            'Renault' => [
                ['name' => 'Logan', 'name_ar' => 'لوجان'],
                ['name' => 'Sandero', 'name_ar' => 'سانديرو'],
                ['name' => 'Fluence', 'name_ar' => 'فلوانس'],
                ['name' => 'Megane', 'name_ar' => 'ميغان'],
                ['name' => 'Talisman', 'name_ar' => 'تاليزمان'],
                ['name' => 'Duster', 'name_ar' => 'داستر'],
                ['name' => 'Kadjar', 'name_ar' => 'كادجار'],
                ['name' => 'Koleos', 'name_ar' => 'كولوس'],
                ['name' => 'Captur', 'name_ar' => 'كابتشر'],
                ['name' => 'Clio', 'name_ar' => 'كليو'],
            ],
            
            // Chevrolet Models
            'Chevrolet' => [
                ['name' => 'Cruze', 'name_ar' => 'كروز'],
                ['name' => 'Malibu', 'name_ar' => 'ماليبو'],
                ['name' => 'Impala', 'name_ar' => 'إمبالا'],
                ['name' => 'Equinox', 'name_ar' => 'إكوينوكس'],
                ['name' => 'Traverse', 'name_ar' => 'ترافيرس'],
                ['name' => 'Tahoe', 'name_ar' => 'تاهو'],
                ['name' => 'Suburban', 'name_ar' => 'سوبربان'],
                ['name' => 'Silverado', 'name_ar' => 'سيلفيرادو'],
                ['name' => 'Colorado', 'name_ar' => 'كولورادو'],
                ['name' => 'Camaro', 'name_ar' => 'كامارو'],
                ['name' => 'Corvette', 'name_ar' => 'كورفيت'],
                ['name' => 'Spark', 'name_ar' => 'سبارك'],
            ],
            
            // Ford Models
            'Ford' => [
                ['name' => 'Focus', 'name_ar' => 'فوكس'],
                ['name' => 'Fusion', 'name_ar' => 'فيوجن'],
                ['name' => 'Mustang', 'name_ar' => 'موستانج'],
                ['name' => 'Escape', 'name_ar' => 'إسكيب'],
                ['name' => 'Explorer', 'name_ar' => 'إكسبلورر'],
                ['name' => 'Expedition', 'name_ar' => 'إكسبيديشن'],
                ['name' => 'F-150', 'name_ar' => 'إف 150'],
                ['name' => 'Ranger', 'name_ar' => 'رينجر'],
                ['name' => 'Edge', 'name_ar' => 'إيدج'],
                ['name' => 'Bronco', 'name_ar' => 'برونكو'],
            ],
            
            // Chinese Brands Models
            'BYD' => [
                ['name' => 'F3', 'name_ar' => 'إف 3'],
                ['name' => 'G3', 'name_ar' => 'جي 3'],
                ['name' => 'S6', 'name_ar' => 'إس 6'],
                ['name' => 'S7', 'name_ar' => 'إس 7'],
                ['name' => 'Tang', 'name_ar' => 'تانج'],
                ['name' => 'Song', 'name_ar' => 'سونج'],
                ['name' => 'Yuan', 'name_ar' => 'يوان'],
                ['name' => 'Qin', 'name_ar' => 'تشين'],
            ],
            
            'Geely' => [
                ['name' => 'Emgrand', 'name_ar' => 'إمجراند'],
                ['name' => 'Vision', 'name_ar' => 'فيجن'],
                ['name' => 'Atlas', 'name_ar' => 'أطلس'],
                ['name' => 'Coolray', 'name_ar' => 'كولراي'],
                ['name' => 'Tugella', 'name_ar' => 'توجيلا'],
                ['name' => 'Okavango', 'name_ar' => 'أوكافانجو'],
            ],
            
            'Chery' => [
                ['name' => 'QQ', 'name_ar' => 'كيو كيو'],
                ['name' => 'Tiggo', 'name_ar' => 'تيجو'],
                ['name' => 'Arrizo', 'name_ar' => 'أريزو'],
                ['name' => 'Fulwin', 'name_ar' => 'فولوين'],
                ['name' => 'Karry', 'name_ar' => 'كاري'],
            ],
            
            // Suzuki Models
            'Suzuki' => [
                ['name' => 'Swift', 'name_ar' => 'سويفت'],
                ['name' => 'Celerio', 'name_ar' => 'سيليريو'],
                ['name' => 'Dzire', 'name_ar' => 'دزاير'],
                ['name' => 'Vitara', 'name_ar' => 'فيتارا'],
                ['name' => 'Jimny', 'name_ar' => 'جيمني'],
                ['name' => 'Grand Vitara', 'name_ar' => 'جراند فيتارا'],
                ['name' => 'SX4', 'name_ar' => 'إس إكس 4'],
                ['name' => 'Kizashi', 'name_ar' => 'كيزاشي'],
                ['name' => 'Baleno', 'name_ar' => 'بالينو'],
                ['name' => 'Ciaz', 'name_ar' => 'سيز'],
            ],
            
            // Mazda Models
            'Mazda' => [
                ['name' => 'Mazda3', 'name_ar' => 'مازدا 3'],
                ['name' => 'Mazda6', 'name_ar' => 'مازدا 6'],
                ['name' => 'CX-3', 'name_ar' => 'سي إكس 3'],
                ['name' => 'CX-5', 'name_ar' => 'سي إكس 5'],
                ['name' => 'CX-9', 'name_ar' => 'سي إكس 9'],
                ['name' => 'MX-5', 'name_ar' => 'إم إكس 5'],
                ['name' => 'RX-8', 'name_ar' => 'آر إكس 8'],
                ['name' => 'Tribute', 'name_ar' => 'تريبيوت'],
                ['name' => 'BT-50', 'name_ar' => 'بي تي 50'],
                ['name' => 'CX-30', 'name_ar' => 'سي إكس 30'],
            ],
            
            // Subaru Models
            'Subaru' => [
                ['name' => 'Impreza', 'name_ar' => 'إمبريزا'],
                ['name' => 'Legacy', 'name_ar' => 'ليجاسي'],
                ['name' => 'Outback', 'name_ar' => 'أوتباك'],
                ['name' => 'Forester', 'name_ar' => 'فورستر'],
                ['name' => 'WRX', 'name_ar' => 'دبليو آر إكس'],
                ['name' => 'BRZ', 'name_ar' => 'بي آر زد'],
                ['name' => 'Ascent', 'name_ar' => 'أسنت'],
                ['name' => 'Crosstrek', 'name_ar' => 'كروستريك'],
            ],
            
            // Isuzu Models
            'Isuzu' => [
                ['name' => 'D-Max', 'name_ar' => 'دي ماكس'],
                ['name' => 'MU-X', 'name_ar' => 'إم يو إكس'],
                ['name' => 'Trooper', 'name_ar' => 'تروبر'],
                ['name' => 'Rodeo', 'name_ar' => 'روديو'],
                ['name' => 'Axiom', 'name_ar' => 'أكسيوم'],
                ['name' => 'Ascender', 'name_ar' => 'أسيندر'],
                ['name' => 'i-Series', 'name_ar' => 'آي سيريز'],
                ['name' => 'NPR', 'name_ar' => 'إن بي آر'],
            ],
            
            // Audi Models
            'Audi' => [
                ['name' => 'A3', 'name_ar' => 'إيه 3'],
                ['name' => 'A4', 'name_ar' => 'إيه 4'],
                ['name' => 'A6', 'name_ar' => 'إيه 6'],
                ['name' => 'A8', 'name_ar' => 'إيه 8'],
                ['name' => 'Q3', 'name_ar' => 'كيو 3'],
                ['name' => 'Q5', 'name_ar' => 'كيو 5'],
                ['name' => 'Q7', 'name_ar' => 'كيو 7'],
                ['name' => 'Q8', 'name_ar' => 'كيو 8'],
                ['name' => 'TT', 'name_ar' => 'تي تي'],
                ['name' => 'R8', 'name_ar' => 'آر 8'],
                ['name' => 'RS6', 'name_ar' => 'آر إس 6'],
                ['name' => 'e-tron', 'name_ar' => 'إي ترون'],
            ],
            
            // Opel Models
            'Opel' => [
                ['name' => 'Astra', 'name_ar' => 'أسترا'],
                ['name' => 'Corsa', 'name_ar' => 'كورسا'],
                ['name' => 'Insignia', 'name_ar' => 'إنسيجنيا'],
                ['name' => 'Vectra', 'name_ar' => 'فيكترا'],
                ['name' => 'Zafira', 'name_ar' => 'زافيرا'],
                ['name' => 'Meriva', 'name_ar' => 'ميريفا'],
                ['name' => 'Antara', 'name_ar' => 'أنتارا'],
                ['name' => 'Mokka', 'name_ar' => 'موكا'],
                ['name' => 'Crossland', 'name_ar' => 'كروس لاند'],
                ['name' => 'Grandland', 'name_ar' => 'جراند لاند'],
            ],
            
            // Skoda Models
            'Skoda' => [
                ['name' => 'Fabia', 'name_ar' => 'فابيا'],
                ['name' => 'Octavia', 'name_ar' => 'أوكتافيا'],
                ['name' => 'Superb', 'name_ar' => 'سوبيرب'],
                ['name' => 'Rapid', 'name_ar' => 'رابيد'],
                ['name' => 'Yeti', 'name_ar' => 'يتي'],
                ['name' => 'Kodiaq', 'name_ar' => 'كودياك'],
                ['name' => 'Karoq', 'name_ar' => 'كاروك'],
                ['name' => 'Kamiq', 'name_ar' => 'كاميك'],
                ['name' => 'Scala', 'name_ar' => 'سكالا'],
                ['name' => 'Enyaq', 'name_ar' => 'إينياك'],
            ],
            
            // Seat Models
            'Seat' => [
                ['name' => 'Ibiza', 'name_ar' => 'إبيزا'],
                ['name' => 'Leon', 'name_ar' => 'ليون'],
                ['name' => 'Toledo', 'name_ar' => 'توليدو'],
                ['name' => 'Altea', 'name_ar' => 'ألتيا'],
                ['name' => 'Ateca', 'name_ar' => 'أتيكا'],
                ['name' => 'Arona', 'name_ar' => 'أرونا'],
                ['name' => 'Tarraco', 'name_ar' => 'تاراكو'],
                ['name' => 'Formentor', 'name_ar' => 'فورمينتور'],
            ],
            
            // Fiat Models
            'Fiat' => [
                ['name' => '500', 'name_ar' => '500'],
                ['name' => 'Punto', 'name_ar' => 'بونتو'],
                ['name' => 'Linea', 'name_ar' => 'لينيا'],
                ['name' => 'Bravo', 'name_ar' => 'برافو'],
                ['name' => 'Doblo', 'name_ar' => 'دوبلو'],
                ['name' => 'Ducato', 'name_ar' => 'دوكاتو'],
                ['name' => 'Panda', 'name_ar' => 'باندا'],
                ['name' => 'Tipo', 'name_ar' => 'تيبو'],
                ['name' => '500X', 'name_ar' => '500 إكس'],
                ['name' => '500L', 'name_ar' => '500 إل'],
            ],
            
            // Jeep Models
            'Jeep' => [
                ['name' => 'Wrangler', 'name_ar' => 'رانجلر'],
                ['name' => 'Cherokee', 'name_ar' => 'شيروكي'],
                ['name' => 'Grand Cherokee', 'name_ar' => 'جراند شيروكي'],
                ['name' => 'Compass', 'name_ar' => 'كومباس'],
                ['name' => 'Renegade', 'name_ar' => 'رينيجيد'],
                ['name' => 'Gladiator', 'name_ar' => 'جلادياتور'],
                ['name' => 'Commander', 'name_ar' => 'كوماندر'],
                ['name' => 'Liberty', 'name_ar' => 'ليبرتي'],
                ['name' => 'Patriot', 'name_ar' => 'باتريوت'],
                ['name' => 'Avenger', 'name_ar' => 'أفينجر'],
            ],
            
            // Dodge Models
            'Dodge' => [
                ['name' => 'Charger', 'name_ar' => 'تشارجر'],
                ['name' => 'Challenger', 'name_ar' => 'تشالنجر'],
                ['name' => 'Durango', 'name_ar' => 'دورانجو'],
                ['name' => 'Journey', 'name_ar' => 'جورني'],
                ['name' => 'Grand Caravan', 'name_ar' => 'جراند كارافان'],
                ['name' => 'Ram', 'name_ar' => 'رام'],
                ['name' => 'Dart', 'name_ar' => 'دارت'],
                ['name' => 'Avenger', 'name_ar' => 'أفينجر'],
                ['name' => 'Caliber', 'name_ar' => 'كاليبر'],
                ['name' => 'Magnum', 'name_ar' => 'ماغنوم'],
            ],
            
            // Cadillac Models
            'Cadillac' => [
                ['name' => 'CTS', 'name_ar' => 'سي تي إس'],
                ['name' => 'ATS', 'name_ar' => 'إيه تي إس'],
                ['name' => 'XTS', 'name_ar' => 'إكس تي إس'],
                ['name' => 'Escalade', 'name_ar' => 'إسكاليد'],
                ['name' => 'SRX', 'name_ar' => 'إس آر إكس'],
                ['name' => 'XT5', 'name_ar' => 'إكس تي 5'],
                ['name' => 'XT6', 'name_ar' => 'إكس تي 6'],
                ['name' => 'CT6', 'name_ar' => 'سي تي 6'],
                ['name' => 'ELR', 'name_ar' => 'إي إل آر'],
                ['name' => 'DTS', 'name_ar' => 'دي تي إس'],
            ],
            
            // Buick Models
            'Buick' => [
                ['name' => 'LaCrosse', 'name_ar' => 'لاكروس'],
                ['name' => 'Regal', 'name_ar' => 'ريجال'],
                ['name' => 'Verano', 'name_ar' => 'فيرانو'],
                ['name' => 'Encore', 'name_ar' => 'إنكور'],
                ['name' => 'Envision', 'name_ar' => 'إنفيجن'],
                ['name' => 'Enclave', 'name_ar' => 'إنكليف'],
                ['name' => 'Century', 'name_ar' => 'سينتوري'],
                ['name' => 'Park Avenue', 'name_ar' => 'بارك أفينيو'],
                ['name' => 'LeSabre', 'name_ar' => 'لي سابر'],
                ['name' => 'Rendezvous', 'name_ar' => 'رينديفو'],
            ],
            
            // Great Wall Models
            'Great Wall' => [
                ['name' => 'Hover', 'name_ar' => 'هافر'],
                ['name' => 'Wingle', 'name_ar' => 'وينجل'],
                ['name' => 'Deer', 'name_ar' => 'دير'],
                ['name' => 'Voleex', 'name_ar' => 'فوليكس'],
                ['name' => 'Florid', 'name_ar' => 'فلوريد'],
                ['name' => 'Peri', 'name_ar' => 'بيري'],
                ['name' => 'Cowry', 'name_ar' => 'كوري'],
                ['name' => 'Haval H6', 'name_ar' => 'هافال إتش 6'],
                ['name' => 'Haval H2', 'name_ar' => 'هافال إتش 2'],
                ['name' => 'Haval H8', 'name_ar' => 'هافال إتش 8'],
            ],
            
            // JAC Models
            'JAC' => [
                ['name' => 'J2', 'name_ar' => 'جاي 2'],
                ['name' => 'J3', 'name_ar' => 'جاي 3'],
                ['name' => 'J5', 'name_ar' => 'جاي 5'],
                ['name' => 'J6', 'name_ar' => 'جاي 6'],
                ['name' => 'S2', 'name_ar' => 'إس 2'],
                ['name' => 'S3', 'name_ar' => 'إس 3'],
                ['name' => 'S5', 'name_ar' => 'إس 5'],
                ['name' => 'T6', 'name_ar' => 'تي 6'],
                ['name' => 'T8', 'name_ar' => 'تي 8'],
                ['name' => 'Refine', 'name_ar' => 'ريفاين'],
            ],
            
            // MG Models
            'MG' => [
                ['name' => 'MG3', 'name_ar' => 'إم جي 3'],
                ['name' => 'MG5', 'name_ar' => 'إم جي 5'],
                ['name' => 'MG6', 'name_ar' => 'إم جي 6'],
                ['name' => 'MG7', 'name_ar' => 'إم جي 7'],
                ['name' => 'ZS', 'name_ar' => 'زد إس'],
                ['name' => 'HS', 'name_ar' => 'إتش إس'],
                ['name' => 'RX5', 'name_ar' => 'آر إكس 5'],
                ['name' => 'RX8', 'name_ar' => 'آر إكس 8'],
                ['name' => 'TF', 'name_ar' => 'تي إف'],
                ['name' => 'GT', 'name_ar' => 'جي تي'],
            ],
            
            // Haval Models
            'Haval' => [
                ['name' => 'H1', 'name_ar' => 'إتش 1'],
                ['name' => 'H2', 'name_ar' => 'إتش 2'],
                ['name' => 'H6', 'name_ar' => 'إتش 6'],
                ['name' => 'H8', 'name_ar' => 'إتش 8'],
                ['name' => 'H9', 'name_ar' => 'إتش 9'],
                ['name' => 'F5', 'name_ar' => 'إف 5'],
                ['name' => 'F7', 'name_ar' => 'إف 7'],
                ['name' => 'Jolion', 'name_ar' => 'جوليون'],
                ['name' => 'Dargo', 'name_ar' => 'دارجو'],
                ['name' => 'Cool Dog', 'name_ar' => 'كول دوج'],
            ],
            
            // Lexus Models
            'Lexus' => [
                ['name' => 'IS', 'name_ar' => 'آي إس'],
                ['name' => 'ES', 'name_ar' => 'إي إس'],
                ['name' => 'GS', 'name_ar' => 'جي إس'],
                ['name' => 'LS', 'name_ar' => 'إل إس'],
                ['name' => 'CT', 'name_ar' => 'سي تي'],
                ['name' => 'NX', 'name_ar' => 'إن إكس'],
                ['name' => 'RX', 'name_ar' => 'آر إكس'],
                ['name' => 'GX', 'name_ar' => 'جي إكس'],
                ['name' => 'LX', 'name_ar' => 'إل إكس'],
                ['name' => 'LC', 'name_ar' => 'إل سي'],
                ['name' => 'RC', 'name_ar' => 'آر سي'],
                ['name' => 'SC', 'name_ar' => 'إس سي'],
            ],
            
            // Infiniti Models
            'Infiniti' => [
                ['name' => 'Q50', 'name_ar' => 'كيو 50'],
                ['name' => 'Q60', 'name_ar' => 'كيو 60'],
                ['name' => 'Q70', 'name_ar' => 'كيو 70'],
                ['name' => 'QX30', 'name_ar' => 'كيو إكس 30'],
                ['name' => 'QX50', 'name_ar' => 'كيو إكس 50'],
                ['name' => 'QX60', 'name_ar' => 'كيو إكس 60'],
                ['name' => 'QX70', 'name_ar' => 'كيو إكس 70'],
                ['name' => 'QX80', 'name_ar' => 'كيو إكس 80'],
                ['name' => 'G35', 'name_ar' => 'جي 35'],
                ['name' => 'G37', 'name_ar' => 'جي 37'],
                ['name' => 'EX35', 'name_ar' => 'إي إكس 35'],
                ['name' => 'FX35', 'name_ar' => 'إف إكس 35'],
            ],
            
            // Acura Models
            'Acura' => [
                ['name' => 'ILX', 'name_ar' => 'آي إل إكس'],
                ['name' => 'TLX', 'name_ar' => 'تي إل إكس'],
                ['name' => 'RLX', 'name_ar' => 'آر إل إكس'],
                ['name' => 'RDX', 'name_ar' => 'آر دي إكس'],
                ['name' => 'MDX', 'name_ar' => 'إم دي إكس'],
                ['name' => 'NSX', 'name_ar' => 'إن إس إكس'],
                ['name' => 'TSX', 'name_ar' => 'تي إس إكس'],
                ['name' => 'RSX', 'name_ar' => 'آر إس إكس'],
                ['name' => 'TL', 'name_ar' => 'تي إل'],
                ['name' => 'RL', 'name_ar' => 'آر إل'],
            ],
            
            // Genesis Models
            'Genesis' => [
                ['name' => 'G70', 'name_ar' => 'جي 70'],
                ['name' => 'G80', 'name_ar' => 'جي 80'],
                ['name' => 'G90', 'name_ar' => 'جي 90'],
                ['name' => 'GV70', 'name_ar' => 'جي في 70'],
                ['name' => 'GV80', 'name_ar' => 'جي في 80'],
                ['name' => 'Coupe', 'name_ar' => 'كوبيه'],
                ['name' => 'Sedan', 'name_ar' => 'سيدان'],
            ],
            
            // Porsche Models
            'Porsche' => [
                ['name' => '911', 'name_ar' => '911'],
                ['name' => 'Boxster', 'name_ar' => 'بوكستر'],
                ['name' => 'Cayman', 'name_ar' => 'كايمان'],
                ['name' => 'Panamera', 'name_ar' => 'باناميرا'],
                ['name' => 'Macan', 'name_ar' => 'ماكان'],
                ['name' => 'Cayenne', 'name_ar' => 'كاين'],
                ['name' => 'Taycan', 'name_ar' => 'تايكان'],
                ['name' => '718', 'name_ar' => '718'],
                ['name' => 'Carrera', 'name_ar' => 'كاريرا'],
                ['name' => 'Turbo', 'name_ar' => 'توربو'],
            ],
            
            // Jaguar Models
            'Jaguar' => [
                ['name' => 'XE', 'name_ar' => 'إكس إي'],
                ['name' => 'XF', 'name_ar' => 'إكس إف'],
                ['name' => 'XJ', 'name_ar' => 'إكس جاي'],
                ['name' => 'F-PACE', 'name_ar' => 'إف بيس'],
                ['name' => 'E-PACE', 'name_ar' => 'إي بيس'],
                ['name' => 'I-PACE', 'name_ar' => 'آي بيس'],
                ['name' => 'F-TYPE', 'name_ar' => 'إف تايب'],
                ['name' => 'XK', 'name_ar' => 'إكس كي'],
                ['name' => 'S-TYPE', 'name_ar' => 'إس تايب'],
                ['name' => 'X-TYPE', 'name_ar' => 'إكس تايب'],
            ],
            
            // Land Rover Models
            'Land Rover' => [
                ['name' => 'Defender', 'name_ar' => 'ديفندر'],
                ['name' => 'Discovery', 'name_ar' => 'ديسكفري'],
                ['name' => 'Discovery Sport', 'name_ar' => 'ديسكفري سبورت'],
                ['name' => 'Freelander', 'name_ar' => 'فريلاندر'],
                ['name' => 'Range Rover Evoque', 'name_ar' => 'رينج روفر إيفوك'],
                ['name' => 'Range Rover Sport', 'name_ar' => 'رينج روفر سبورت'],
                ['name' => 'Range Rover Velar', 'name_ar' => 'رينج روفر فيلار'],
                ['name' => 'LR2', 'name_ar' => 'إل آر 2'],
                ['name' => 'LR3', 'name_ar' => 'إل آر 3'],
                ['name' => 'LR4', 'name_ar' => 'إل آر 4'],
            ],
            
            // Range Rover Models
            'Range Rover' => [
                ['name' => 'Range Rover', 'name_ar' => 'رينج روفر'],
                ['name' => 'Range Rover Sport', 'name_ar' => 'رينج روفر سبورت'],
                ['name' => 'Range Rover Evoque', 'name_ar' => 'رينج روفر إيفوك'],
                ['name' => 'Range Rover Velar', 'name_ar' => 'رينج روفر فيلار'],
                ['name' => 'Range Rover Classic', 'name_ar' => 'رينج روفر كلاسيك'],
            ],
            
            // Bentley Models
            'Bentley' => [
                ['name' => 'Continental', 'name_ar' => 'كونتيننتال'],
                ['name' => 'Flying Spur', 'name_ar' => 'فلاينج سبير'],
                ['name' => 'Bentayga', 'name_ar' => 'بنتايغا'],
                ['name' => 'Mulsanne', 'name_ar' => 'مولسان'],
                ['name' => 'Azure', 'name_ar' => 'أزور'],
                ['name' => 'Arnage', 'name_ar' => 'أرناج'],
                ['name' => 'Brooklands', 'name_ar' => 'بروكلاندز'],
                ['name' => 'Turbo R', 'name_ar' => 'توربو آر'],
            ],
            
            // Rolls-Royce Models
            'Rolls-Royce' => [
                ['name' => 'Phantom', 'name_ar' => 'فانتوم'],
                ['name' => 'Ghost', 'name_ar' => 'جوست'],
                ['name' => 'Wraith', 'name_ar' => 'راث'],
                ['name' => 'Dawn', 'name_ar' => 'داون'],
                ['name' => 'Cullinan', 'name_ar' => 'كولينان'],
                ['name' => 'Silver Shadow', 'name_ar' => 'سيلفر شادو'],
                ['name' => 'Silver Spirit', 'name_ar' => 'سيلفر سبيريت'],
                ['name' => 'Corniche', 'name_ar' => 'كورنيش'],
            ],
            
            // Ferrari Models
            'Ferrari' => [
                ['name' => '488', 'name_ar' => '488'],
                ['name' => 'F8', 'name_ar' => 'إف 8'],
                ['name' => 'SF90', 'name_ar' => 'إس إف 90'],
                ['name' => 'Roma', 'name_ar' => 'روما'],
                ['name' => 'Portofino', 'name_ar' => 'بورتوفينو'],
                ['name' => 'California', 'name_ar' => 'كاليفورنيا'],
                ['name' => '458', 'name_ar' => '458'],
                ['name' => '599', 'name_ar' => '599'],
                ['name' => '612', 'name_ar' => '612'],
                ['name' => 'Enzo', 'name_ar' => 'إنزو'],
            ],
            
            // Lamborghini Models
            'Lamborghini' => [
                ['name' => 'Huracan', 'name_ar' => 'هوراكان'],
                ['name' => 'Aventador', 'name_ar' => 'أفينتادور'],
                ['name' => 'Urus', 'name_ar' => 'أوروس'],
                ['name' => 'Gallardo', 'name_ar' => 'جالاردو'],
                ['name' => 'Murcielago', 'name_ar' => 'مورسيلاجو'],
                ['name' => 'Diablo', 'name_ar' => 'ديابلو'],
                ['name' => 'Countach', 'name_ar' => 'كونتاش'],
                ['name' => 'Espada', 'name_ar' => 'إسبادا'],
                ['name' => 'Jarama', 'name_ar' => 'جاراما'],
                ['name' => 'Miura', 'name_ar' => 'ميورا'],
            ],
            
            // Maserati Models
            'Maserati' => [
                ['name' => 'Ghibli', 'name_ar' => 'غيبلي'],
                ['name' => 'Quattroporte', 'name_ar' => 'كواتروبورت'],
                ['name' => 'Levante', 'name_ar' => 'ليفانتي'],
                ['name' => 'GranTurismo', 'name_ar' => 'جران توريزمو'],
                ['name' => 'GranCabrio', 'name_ar' => 'جران كابريو'],
                ['name' => 'Coupe', 'name_ar' => 'كوبيه'],
                ['name' => 'Spyder', 'name_ar' => 'سبايدر'],
                ['name' => '3200 GT', 'name_ar' => '3200 جي تي'],
                ['name' => 'Biturbo', 'name_ar' => 'بيتوربو'],
                ['name' => 'Khamsin', 'name_ar' => 'خمسين'],
            ],
            
            // Aston Martin Models
            'Aston Martin' => [
                ['name' => 'DB11', 'name_ar' => 'دي بي 11'],
                ['name' => 'Vantage', 'name_ar' => 'فانتاج'],
                ['name' => 'DBS', 'name_ar' => 'دي بي إس'],
                ['name' => 'Rapide', 'name_ar' => 'رابيد'],
                ['name' => 'Vanquish', 'name_ar' => 'فانكويش'],
                ['name' => 'DB9', 'name_ar' => 'دي بي 9'],
                ['name' => 'V8 Vantage', 'name_ar' => 'في 8 فانتاج'],
                ['name' => 'DB7', 'name_ar' => 'دي بي 7'],
                ['name' => 'Virage', 'name_ar' => 'فيراج'],
                ['name' => 'Cygnet', 'name_ar' => 'سايجنت'],
            ],
            
            // Daihatsu Models
            'Daihatsu' => [
                ['name' => 'Terios', 'name_ar' => 'تيريوس'],
                ['name' => 'Sirion', 'name_ar' => 'سيريون'],
                ['name' => 'Charade', 'name_ar' => 'شاراد'],
                ['name' => 'Mira', 'name_ar' => 'ميرا'],
                ['name' => 'Move', 'name_ar' => 'موف'],
                ['name' => 'Copen', 'name_ar' => 'كوبن'],
                ['name' => 'Materia', 'name_ar' => 'ماتيريا'],
                ['name' => 'Rocky', 'name_ar' => 'روكي'],
                ['name' => 'Feroza', 'name_ar' => 'فيروزا'],
                ['name' => 'Applause', 'name_ar' => 'أبلوس'],
            ],
            
            // SsangYong Models
            'SsangYong' => [
                ['name' => 'Korando', 'name_ar' => 'كوراندو'],
                ['name' => 'Rexton', 'name_ar' => 'ريكستون'],
                ['name' => 'Tivoli', 'name_ar' => 'تيفولي'],
                ['name' => 'Actyon', 'name_ar' => 'أكتيون'],
                ['name' => 'Kyron', 'name_ar' => 'كيرون'],
                ['name' => 'Rodius', 'name_ar' => 'روديوس'],
                ['name' => 'Stavic', 'name_ar' => 'ستافيك'],
                ['name' => 'Musso', 'name_ar' => 'موسو'],
                ['name' => 'Chairman', 'name_ar' => 'تشيرمان'],
                ['name' => 'Istana', 'name_ar' => 'إستانا'],
            ],
            
            // Proton Models
            'Proton' => [
                ['name' => 'Saga', 'name_ar' => 'ساجا'],
                ['name' => 'Persona', 'name_ar' => 'بيرسونا'],
                ['name' => 'Wira', 'name_ar' => 'ويرا'],
                ['name' => 'Satria', 'name_ar' => 'ساتريا'],
                ['name' => 'Putra', 'name_ar' => 'بترا'],
                ['name' => 'Tiara', 'name_ar' => 'تيارا'],
                ['name' => 'Arena', 'name_ar' => 'أرينا'],
                ['name' => 'Juara', 'name_ar' => 'جوارا'],
                ['name' => 'Exora', 'name_ar' => 'إكسورا'],
                ['name' => 'Preve', 'name_ar' => 'بريف'],
            ],
            
            // Perodua Models
            'Perodua' => [
                ['name' => 'Myvi', 'name_ar' => 'مايفي'],
                ['name' => 'Viva', 'name_ar' => 'فيفا'],
                ['name' => 'Kelisa', 'name_ar' => 'كليسا'],
                ['name' => 'Kenari', 'name_ar' => 'كناري'],
                ['name' => 'Kancil', 'name_ar' => 'كانسيل'],
                ['name' => 'Rusa', 'name_ar' => 'روسا'],
                ['name' => 'Kembara', 'name_ar' => 'كمبارا'],
                ['name' => 'Alza', 'name_ar' => 'ألزا'],
                ['name' => 'Axia', 'name_ar' => 'أكسيا'],
                ['name' => 'Bezza', 'name_ar' => 'بيزا'],
            ],
            
            // Tata Models
            'Tata' => [
                ['name' => 'Nano', 'name_ar' => 'نانو'],
                ['name' => 'Indica', 'name_ar' => 'إنديكا'],
                ['name' => 'Indigo', 'name_ar' => 'إنديجو'],
                ['name' => 'Safari', 'name_ar' => 'سفاري'],
                ['name' => 'Sumo', 'name_ar' => 'سومو'],
                ['name' => 'Xenon', 'name_ar' => 'زينون'],
                ['name' => 'Aria', 'name_ar' => 'أريا'],
                ['name' => 'Vista', 'name_ar' => 'فيستا'],
                ['name' => 'Manza', 'name_ar' => 'مانزا'],
                ['name' => 'Bolt', 'name_ar' => 'بولت'],
            ],
            
            // Mahindra Models
            'Mahindra' => [
                ['name' => 'Scorpio', 'name_ar' => 'سكوربيو'],
                ['name' => 'Bolero', 'name_ar' => 'بوليرو'],
                ['name' => 'XUV500', 'name_ar' => 'إكس يو في 500'],
                ['name' => 'Xylo', 'name_ar' => 'زيلو'],
                ['name' => 'Thar', 'name_ar' => 'ثار'],
                ['name' => 'Verito', 'name_ar' => 'فيريتو'],
                ['name' => 'Quanto', 'name_ar' => 'كوانتو'],
                ['name' => 'KUV100', 'name_ar' => 'كي يو في 100'],
                ['name' => 'TUV300', 'name_ar' => 'تي يو في 300'],
                ['name' => 'Marazzo', 'name_ar' => 'مارازو'],
            ],
            
            // Force Models
            'Force' => [
                ['name' => 'Gurkha', 'name_ar' => 'غوركا'],
                ['name' => 'Traveller', 'name_ar' => 'ترافيلر'],
                ['name' => 'Trax', 'name_ar' => 'تراكس'],
                ['name' => 'One', 'name_ar' => 'وان'],
                ['name' => 'Cruiser', 'name_ar' => 'كروزر'],
                ['name' => 'Roadstar', 'name_ar' => 'رودستار'],
                ['name' => 'Balwan', 'name_ar' => 'بالوان'],
                ['name' => 'Hansa', 'name_ar' => 'هانسا'],
                ['name' => 'Matador', 'name_ar' => 'ماتادور'],
                ['name' => 'Citiline', 'name_ar' => 'سيتيلاين'],
            ],
            
            // Ashok Leyland Models
            'Ashok Leyland' => [
                ['name' => 'Dost', 'name_ar' => 'دوست'],
                ['name' => 'Partner', 'name_ar' => 'بارتنر'],
                ['name' => 'Stile', 'name_ar' => 'ستايل'],
                ['name' => 'Viking', 'name_ar' => 'فايكينج'],
                ['name' => 'Cargo', 'name_ar' => 'كارغو'],
                ['name' => 'Truck', 'name_ar' => 'تراك'],
                ['name' => 'Bus', 'name_ar' => 'باص'],
                ['name' => 'Titan', 'name_ar' => 'تايتان'],
                ['name' => 'Comet', 'name_ar' => 'كوميت'],
                ['name' => 'Cheetah', 'name_ar' => 'شيتا'],
            ],
        ];

        foreach ($models as $brandName => $brandModels) {
            $brand = Brand::where('name', $brandName)->first();
            if (!$brand) continue;

            foreach ($brandModels as $modelData) {
                CarModel::firstOrCreate([
                    'brand_id' => $brand->id,
                    'name' => $modelData['name'],
                ], $modelData);
            }
        }
    }
}
