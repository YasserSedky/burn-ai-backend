<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\BurnScan;
use App\Models\CareReminder;
use App\Models\Consultation;
use App\Models\EmergencyContact;
use App\Models\FirstAidGuide;
use App\Models\Hospital;
use App\Models\ReminderLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin & Doctor Accounts
        $admin = User::updateOrCreate(
            ['email' => 'admin@burnai.eg'],
            [
                'name' => 'مدير النظام الطبي',
                'phone' => '01000000001',
                'password' => Hash::make('Admin@123456'),
                'role' => 'admin',
                'blood_type' => 'O+',
                'city' => 'القاهرة، مصر',
                'medical_file_number' => '#ADM-00001',
                'is_active' => true,
                'is_verified' => true,
            ]
        );

        $doctor = User::updateOrCreate(
            ['email' => 'doctor@burnai.eg'],
            [
                'name' => 'د. كريم عبد الرحمن',
                'phone' => '01000000002',
                'password' => Hash::make('Doctor@123456'),
                'role' => 'doctor',
                'blood_type' => 'A+',
                'city' => 'القاهرة الجديدة، مصر',
                'medical_file_number' => '#DOC-00002',
                'is_active' => true,
                'is_verified' => true,
            ]
        );

        // 2. Demo Patient Account (matches existing Flutter UI persona)
        $patient = User::updateOrCreate(
            ['phone' => '01023456789'],
            [
                'name' => 'أحمد الشناوي',
                'email' => 'ahmed@burnai.eg',
                'password' => Hash::make('Patient@123456'),
                'role' => 'patient',
                'blood_type' => 'O+',
                'city' => 'القاهرة، مصر',
                'medical_file_number' => '#EG-89421',
                'has_diabetes_or_allergy' => false,
                'medical_notes' => 'متابعة منتظمة لحرق الساعد واليد اليسرى مع استجابة جيدة للعلاج.',
                'is_active' => true,
                'is_verified' => true,
                'notify_dressing' => true,
                'notify_audio' => true,
                'notify_daily_camera' => false,
            ]
        );

        $patient2 = User::updateOrCreate(
            ['phone' => '01122334455'],
            [
                'name' => 'سارة محمود حسن',
                'email' => 'sara@burnai.eg',
                'password' => Hash::make('Patient@123456'),
                'role' => 'patient',
                'blood_type' => 'B+',
                'city' => 'الجيزة، مصر',
                'medical_file_number' => '#EG-75210',
                'has_diabetes_or_allergy' => true,
                'medical_notes' => 'مريضة سكري من النوع الثاني - تتطلب عناية تعقيم مكثفة.',
                'is_active' => true,
                'is_verified' => true,
            ]
        );

        $patient3 = User::updateOrCreate(
            ['phone' => '01234567890'],
            [
                'name' => 'يوسف خالد علي',
                'email' => 'youssef@burnai.eg',
                'password' => Hash::make('Patient@123456'),
                'role' => 'patient',
                'blood_type' => 'AB+',
                'city' => 'الإسكندرية، مصر',
                'medical_file_number' => '#EG-61044',
                'has_diabetes_or_allergy' => false,
                'is_active' => true,
                'is_verified' => true,
            ]
        );

        // 3. Accredited Hospitals & Burn Centers
        $hospitalsData = [
            [
                'name' => 'مستشفى أهل مصر لعلاج الحروق',
                'governorate' => 'القاهرة',
                'address' => 'التجمع الأول، محور السادات، القاهرة الجديدة',
                'phone' => '0226142000',
                'hotline' => '16863',
                'type' => 'specialized_burn_center',
                'has_tissue_bank' => true,
                'is_24_7' => true,
                'latitude' => 30.044420,
                'longitude' => 31.435710,
            ],
            [
                'name' => 'وحدة الحروق والتجميل - مستشفى قصر العيني',
                'governorate' => 'القاهرة',
                'address' => 'شارع قصر العيني، المنيل، القاهرة',
                'phone' => '0223646394',
                'hotline' => '123',
                'type' => 'university_hospital',
                'has_tissue_bank' => true,
                'is_24_7' => true,
                'latitude' => 30.031520,
                'longitude' => 31.227940,
            ],
            [
                'name' => 'مستشفى الحلمية العسكري للحروق والتجميل',
                'governorate' => 'القاهرة',
                'address' => 'ميدان الحلمية، حلمية الزيتون، القاهرة',
                'phone' => '0226334512',
                'hotline' => '123',
                'type' => 'specialized_burn_center',
                'has_tissue_bank' => false,
                'is_24_7' => true,
                'latitude' => 30.111200,
                'longitude' => 31.318900,
            ],
            [
                'name' => 'وحدة حروق مستشفيات جامعة عين شمس (الدمرداش)',
                'governorate' => 'القاهرة',
                'address' => 'شارع رمسيس، العباسية، القاهرة',
                'phone' => '0224821890',
                'hotline' => '123',
                'type' => 'university_hospital',
                'has_tissue_bank' => true,
                'is_24_7' => true,
                'latitude' => 30.077200,
                'longitude' => 31.277500,
            ],
            [
                'name' => 'مركز الحروق - مستشفى أم المصريين العام',
                'governorate' => 'الجيزة',
                'address' => 'شارع صلاح سالم، ميدان الجيزة',
                'phone' => '0235721455',
                'hotline' => '123',
                'type' => 'general_er',
                'has_tissue_bank' => false,
                'is_24_7' => true,
                'latitude' => 30.013100,
                'longitude' => 31.208900,
            ],
            [
                'name' => 'وحدة الحروق بمستشفى رأس التين العام',
                'governorate' => 'الإسكندرية',
                'address' => 'الأنفوشي، الجمرك، الإسكندرية',
                'phone' => '034809123',
                'hotline' => '123',
                'type' => 'specialized_burn_center',
                'has_tissue_bank' => false,
                'is_24_7' => true,
                'latitude' => 31.210200,
                'longitude' => 29.883400,
            ],
            [
                'name' => 'وحدة علاج الحروق - مستشفى أسيوط الجامعي',
                'governorate' => 'أسيوط',
                'address' => 'شارع الجامعة، أسيوط',
                'phone' => '0882332278',
                'hotline' => '123',
                'type' => 'university_hospital',
                'has_tissue_bank' => true,
                'is_24_7' => true,
                'latitude' => 27.186900,
                'longitude' => 31.168600,
            ],
        ];

        foreach ($hospitalsData as $item) {
            Hospital::updateOrCreate(['name' => $item['name']], $item);
        }

        // 4. First Aid Guides
        $guidesData = [
            [
                'slug' => 'flame-fire-burns',
                'title' => 'لهب ونار مباشرة',
                'burn_type' => 'لهب / نار',
                'short_description' => 'إيقاف الاشتعال فوراً، تغطية الموضع بشاش معقم، وتجنب فتح الفقاعات.',
                'icon_name' => 'local_fire_department',
                'color_hex' => '#DC2626',
                'sort_order' => 1,
                'steps' => [
                    ['step' => 1, 'title' => 'إيقاف مصدر اللهب:', 'desc' => 'توقف عن الحركة واستلقِ وتدحرج لإطفاء أي اشتعال بالملابس مع تغطية الوجه باليدين.'],
                    ['step' => 2, 'title' => 'نزع الإكسسوارات بحذر:', 'desc' => 'انزع الساعات والخواتم والأحزمة قبل حدوث التورم، ولا تنزع الملابس الملتصقة بالجلد.'],
                    ['step' => 3, 'title' => 'التبريد بماء فاتر:', 'desc' => 'برّد الحرق بماء صنبور جاري معتدل الحرارة لمدة 15 إلى 20 دقيقة متواصلة.'],
                    ['step' => 4, 'title' => 'تغطية معقمة:', 'desc' => 'غطِّ المنطقة بشاش فازليني طبي معقم أو غلاف نظيف غير لاصق.'],
                    ['step' => 5, 'title' => 'مراقبة الصدمة والتنفس:', 'desc' => 'في حالة حروق الوجه أو استنشاق الدخان أو اتساع المساحة، اتصل بالإسعاف 123 فوراً.'],
                ],
                'do_not_list' => [
                    'لا تضع الثلج المباشر لأنه يسبب تلفاً إضافياً بالأنسجة.',
                    'لا تستخدم معجون الأسنان أو البن أو الدقيق أو الزيوت المنزلية.',
                    'لا تفتح الفقاعات المائية لمنع العدوى البكتيرية.',
                ],
                'emergency_threshold' => 'اتصل فوراً بـ 123 إذا شمل الحرق الوجه أو الرقبة أو أكثر من 10% من الجسم.',
            ],
            [
                'slug' => 'hot-liquids-scalds',
                'title' => 'سوائل ساخنة',
                'burn_type' => 'سائل ساخن (شاي/ماء)',
                'short_description' => 'ماء جاري معتدل 20 دقيقة، نزع الملابس بحذر وتجنب الثلج تماماً.',
                'icon_name' => 'water_drop',
                'color_hex' => '#EA580C',
                'sort_order' => 2,
                'steps' => [
                    ['step' => 1, 'title' => 'إبعاد السائل الساخن:', 'desc' => 'أبعد المصاب فوراً عن مصدر الماء أو الزيت الساخن أو البخار.'],
                    ['step' => 2, 'title' => 'نزع الملابس المشبعة:', 'desc' => 'انزع الملابس المبللة بالسائل الساخن بسرعة ولطف إلا إذا كانت ملتصقة بالجلد.'],
                    ['step' => 3, 'title' => 'التبريد المستمر 20 دقيقة:', 'desc' => 'استخدم ماء صنبور جاري معتدل البرودة لتبديد الحرارة المحتبسة بالجلد.'],
                    ['step' => 4, 'title' => 'مرهم ميبو وشاش معقم:', 'desc' => 'ضع طبقة رقيقة من كريم الحروق المعقم وغطِّ الموضع بشاش غير لاصق.'],
                ],
                'do_not_list' => [
                    'لا تضع الزبدة أو السمن أو البيض على الحرق.',
                    'لا تغمر مساحات كبيرة من جسم الطفل بماء مثلج لتجنب انخفاض الحرارة.',
                ],
                'emergency_threshold' => 'راجع الطوارئ إذا أصاب السائل الساخن الأطفال أو منطقة المفاصل أو تجاوز حجم كف اليد.',
            ],
            [
                'slug' => 'sun-burns',
                'title' => 'حروق الشمس',
                'burn_type' => 'حروق شمس',
                'short_description' => 'كمادات باردة مرطبة، الإكثار من شرب السوائل واستخدام الصبار الطبيعي.',
                'icon_name' => 'wb_sunny',
                'color_hex' => '#D97706',
                'sort_order' => 3,
                'steps' => [
                    ['step' => 1, 'title' => 'الانتقال لمكان مظلل:', 'desc' => 'ابتعد عن أشعة الشمس المباشرة واجلس في غرفة باردة جيدة التهوية.'],
                    ['step' => 2, 'title' => 'كمادات فاترة وترطيب:', 'desc' => 'استخدم كمادات ماء معتدل البرودة ثم ضع جل الصبار الطبي أو مرطب خالٍ من الكحول.'],
                    ['step' => 3, 'title' => 'تعويض السوائل:', 'desc' => 'اشرب كميات وفيرة من الماء والمحاليل المرطبة لتعويض الجفاف.'],
                ],
                'do_not_list' => [
                    'تجنب الكريمات المعطرة أو المقشرات الكيميائية على الجلد الملتهب.',
                    'لا تتعرض للشمس مجدداً قبل شفاء الاحمرار تماماً.',
                ],
                'emergency_threshold' => 'اطلب الرعاية الطبية عند ظهور حمى، دوار شديد، أو فقاعات واسعة.',
            ],
            [
                'slug' => 'chemical-burns',
                'title' => 'مواد كيميائية',
                'burn_type' => 'مواد كيميائية',
                'short_description' => 'غسيل بماء وفير لمدة لا تقل عن 30 دقيقة لحين وصول المسعف الطبي.',
                'icon_name' => 'science',
                'color_hex' => '#B45309',
                'sort_order' => 4,
                'steps' => [
                    ['step' => 1, 'title' => 'إزالة المادة الجافة أولاً:', 'desc' => 'ارتدِ قفازات وامسح أي مسحوق كيميائي جاف برفق قبل الغسيل بالماء.'],
                    ['step' => 2, 'title' => 'غسيل متواصل 30 دقيقة:', 'desc' => 'اغسل الجلد بماء جاري وفير وبضغط لطيف لإزالة المادة الكيميائية بالكامل.'],
                    ['step' => 3, 'title' => 'التوجه للطوارئ مع العبوة:', 'desc' => 'احتفظ باسم المادة أو عبوتها لعرضها على طبيب السموم والحروق.'],
                ],
                'do_not_list' => [
                    'لا تحاول معادلة الحمض بقلوي أو العكس لأن ذلك يولد حرارة تحرق الجلد.',
                    'لا تلمس المادة الكيميائية بيدين عاريتين.',
                ],
                'emergency_threshold' => 'كل الحروق الكيميائية أو إصابات العين تتطلب تقييم طوارئ عاجل على 123.',
            ],
            [
                'slug' => 'electrical-contact-burns',
                'title' => 'كهرباء وتلامس',
                'burn_type' => 'كهرباء / تلامس',
                'short_description' => 'فصل مصدر التيار أولاً بأمان تام، فحص التنفس، والتوجه للطوارئ فوراً.',
                'icon_name' => 'bolt',
                'color_hex' => '#7C3AED',
                'sort_order' => 5,
                'steps' => [
                    ['step' => 1, 'title' => 'فصل التيار الكهربائي:', 'desc' => 'افصل القاطع الرئيسي ولا تلمس المصاب أبداً قبل التأكد من انقطاع الكهرباء.'],
                    ['step' => 2, 'title' => 'تقييم الوعي والنبض:', 'desc' => 'تأكد من تنفس المصاب واتصل فوراً بالإسعاف 123 لضرورة رسم القلب.'],
                    ['step' => 3, 'title' => 'تغطية نقاط الدخول والخروج:', 'desc' => 'غطِّ مواضع الحرق الظاهرة بشاش معقم جاف وانتظر الإسعاف.'],
                ],
                'do_not_list' => [
                    'لا تقترب من أسلاك الضغط العالي أو الماء المكهرب.',
                    'لا تستهين بصغر حجم الحرق السطحي لأن الإصابة الكهربائية قد تكون عميقة داخلياً.',
                ],
                'emergency_threshold' => 'الحروق الكهربائية حالة طارئة دائماً وتستدعي الاتصال الفوري بـ 123.',
            ],
        ];

        foreach ($guidesData as $guide) {
            FirstAidGuide::updateOrCreate(['slug' => $guide['slug']], $guide);
        }

        // 5. Seed Scans, Reminders, Contacts, Consultations, Notifications for Demo Patients
        if (BurnScan::count() === 0) {
            $scan1 = BurnScan::create([
                'user_id' => $patient->id,
                'case_title' => 'حرق الساعد واليد اليسرى',
                'burn_cause' => 'سائل ساخن (شاي/ماء)',
                'body_location' => 'الذراع / اليد',
                'burn_degree' => 'second_superficial',
                'burn_degree_label' => 'حرق من الدرجة الثانية السطحية',
                'estimated_depth' => 'سطحي (البشرة وجزء من الأدمة)',
                'tbsa_percentage' => 3.0,
                'scarring_risk' => 'منخفض جداً',
                'confidence_score' => 94,
                'healing_progress' => 75,
                'infection_signs' => false,
                'is_critical' => false,
                'status' => 'under_observation',
                'ai_summary' => 'يصيب البشرة وجزءاً خفيفاً من الأدمة مع احمرار وتجمع سوائل خفيف ومؤشرات التئام ممتازة.',
                'reassurance_note' => 'لا داعي للقلق أو التوتر؛ الحالة قابلة تماماً للعلاج السريع والشفاء المنزلي مع العناية الصحيحة والمتابعة المنتظمة.',
                'first_aid_steps' => [
                    ['step' => 1, 'title' => 'تبريد مستمر:', 'desc' => 'وضع ماء فاتر جاري (من الصنبور، غير مثلج) على منطقة الحرق لمدة 15 دقيقة كاملة.'],
                    ['step' => 2, 'title' => 'حماية معقمة:', 'desc' => 'تجفيف لطيف وتغطية الحرق بشاش فازلين طبي معقم مع مرهم ميبو.'],
                ],
                'warnings' => [
                    ['title' => 'معجون الأسنان', 'subtitle' => 'يحبس الحرارة', 'icon' => 'block'],
                    ['title' => 'الثلج المباشر', 'subtitle' => 'يميت الخلايا', 'icon' => 'ac_unit'],
                    ['title' => 'البن أو الدقيق', 'subtitle' => 'يسبب تلوثاً حاداً', 'icon' => 'grain'],
                ],
                'doctor_notes' => 'الاستمرار على مرهم ميبو والضمادة غير اللاصقة كل 12 ساعة.',
                'reviewed_by' => $doctor->id,
                'reviewed_at' => now()->subDays(2),
                'created_at' => now()->subDays(6),
            ]);

            $scan2 = BurnScan::create([
                'user_id' => $patient->id,
                'case_title' => 'حرق الساعد الأيمن',
                'burn_cause' => 'لهب / نار',
                'body_location' => 'الذراع / اليد',
                'burn_degree' => 'second_superficial',
                'burn_degree_label' => 'حرق من الدرجة الثانية السطحية',
                'estimated_depth' => 'سطحي',
                'tbsa_percentage' => 2.5,
                'scarring_risk' => 'منخفض',
                'confidence_score' => 92,
                'healing_progress' => 68,
                'infection_signs' => false,
                'is_critical' => false,
                'status' => 'under_observation',
                'ai_summary' => 'تحسن واضح في التئام الأنسجة بنسبة 68% خلال 4 أيام بدون علامات عدوى بكتيرية.',
                'reassurance_note' => 'تابع تطبيق المرهم المهدئ وتجنب التعرض المباشر للحرارة.',
                'first_aid_steps' => [
                    ['step' => 1, 'title' => 'تنظيف فسيولوجي:', 'desc' => 'غسل الجرح بمحلول ملح معقم 0.9% قبل كل ضمادة.'],
                ],
                'warnings' => [
                    ['title' => 'معجون الأسنان', 'subtitle' => 'يحبس الحرارة', 'icon' => 'block'],
                    ['title' => 'الثلج المباشر', 'subtitle' => 'يميت الخلايا', 'icon' => 'ac_unit'],
                    ['title' => 'البن أو الدقيق', 'subtitle' => 'يسبب تلوثاً حاداً', 'icon' => 'grain'],
                ],
                'created_at' => now()->subDays(4),
            ]);

            BurnScan::create([
                'user_id' => $patient->id,
                'case_title' => 'حرق سطحي بكف اليد',
                'burn_cause' => 'سائل ساخن (شاي/ماء)',
                'body_location' => 'الذراع / اليد',
                'burn_degree' => 'first',
                'burn_degree_label' => 'حرق من الدرجة الأولى (سطحي)',
                'estimated_depth' => 'سطحي (البشرة فقط)',
                'tbsa_percentage' => 1.0,
                'scarring_risk' => 'منعدم',
                'confidence_score' => 96,
                'healing_progress' => 100,
                'infection_signs' => false,
                'is_critical' => false,
                'status' => 'healed',
                'ai_summary' => 'تم الشفاء الكامل للطبقة السطحية دون أي آثار جانبية.',
                'reassurance_note' => 'الحالة مكتملة الشفاء.',
                'first_aid_steps' => [
                    ['step' => 1, 'title' => 'ترطيب الجلد:', 'desc' => 'الاستمرار بالترطيب الخفيف لمدة 48 ساعة.'],
                ],
                'warnings' => [
                    ['title' => 'معجون الأسنان', 'subtitle' => 'يحبس الحرارة', 'icon' => 'block'],
                ],
                'created_at' => now()->subDays(15),
            ]);

            $criticalScan = BurnScan::create([
                'user_id' => $patient2->id,
                'case_title' => 'حرق الوجه والذراع (حالة حرجة)',
                'burn_cause' => 'لهب / نار',
                'body_location' => 'الوجه',
                'burn_degree' => 'second_deep',
                'burn_degree_label' => 'حرق من الدرجة الثانية العميقة',
                'estimated_depth' => 'جزئي عميق',
                'tbsa_percentage' => 8.5,
                'scarring_risk' => 'متوسط إلى مرتفع',
                'confidence_score' => 93,
                'healing_progress' => 20,
                'infection_signs' => false,
                'is_critical' => true,
                'status' => 'critical',
                'ai_summary' => 'إصابة في منطقة حساسة (الوجه) مع تاريخ سكري يتطلب إشرافاً طبياً مباشراً.',
                'reassurance_note' => 'تواصل مع مستشفى أهل مصر فوراً لجدولة الفحص السريري.',
                'first_aid_steps' => [
                    ['step' => 1, 'title' => 'تبريد فاتر وتغطية معقمة:', 'desc' => 'عدم استخدام مراهم غير موصوفة طبياً على الوجه.'],
                ],
                'warnings' => [
                    ['title' => 'الثلج المباشر', 'subtitle' => 'يميت الخلايا', 'icon' => 'ac_unit'],
                ],
                'created_at' => now()->subHours(5),
            ]);

            BurnScan::create([
                'user_id' => $patient3->id,
                'case_title' => 'حرق الساق - مواد كيميائية',
                'burn_cause' => 'مواد كيميائية',
                'body_location' => 'الساق',
                'burn_degree' => 'second_superficial',
                'burn_degree_label' => 'حرق من الدرجة الثانية السطحية',
                'estimated_depth' => 'سطحي جزئي',
                'tbsa_percentage' => 4.0,
                'scarring_risk' => 'منخفض',
                'confidence_score' => 90,
                'healing_progress' => 50,
                'infection_signs' => false,
                'is_critical' => false,
                'status' => 'under_observation',
                'ai_summary' => 'تحسن جيد بعد الغسيل الفوري بالماء الجاري لمدة 30 دقيقة.',
                'reassurance_note' => 'استمر في تغيير الضمادة بانتظام.',
                'first_aid_steps' => [
                    ['step' => 1, 'title' => 'غسيل معقم:', 'desc' => 'تطهير لطيف بمحلول فسيولوجي.'],
                ],
                'warnings' => [
                    ['title' => 'البن أو الدقيق', 'subtitle' => 'يسبب تلوثاً حاداً', 'icon' => 'grain'],
                ],
                'created_at' => now()->subDays(2),
            ]);

            // Care Reminders for primary patient
            $rem1 = CareReminder::create([
                'user_id' => $patient->id,
                'burn_scan_id' => $scan1->id,
                'title' => 'تغيير الضمادة وتنظيف الجرح بمحلول الملح',
                'description' => 'تنظيف دقيق بمحلول فسيولوجي معقم 0.9% وتجديد الشاش الفازليني المعقم مع مرهم ميبو.',
                'type' => 'dressing',
                'frequency_label' => 'كل 12 ساعة • القادم: 8:00 م',
                'next_due_at' => now()->setTime(18, 0),
                'is_active' => true,
                'last_completed_at' => now()->setTime(8, 15),
            ]);

            $rem2 = CareReminder::create([
                'user_id' => $patient->id,
                'burn_scan_id' => $scan1->id,
                'title' => 'وضع مرهم الترطيب المهدئ (ميبو / كريم حروق)',
                'description' => 'طبقة رقيقة متساوية بسمك 1 ملم فوق موضع الحرق لتسريع تجدد الخلايا.',
                'type' => 'ointment',
                'frequency_label' => '3 مرات يومياً • الجرعة التالية: 2:00 م',
                'next_due_at' => now()->setTime(14, 0),
                'is_active' => true,
                'doses' => [
                    ['key' => 'morning', 'label' => 'الصباح', 'done' => true],
                    ['key' => 'noon', 'label' => 'الظهيرة', 'done' => false],
                    ['key' => 'evening', 'label' => 'المساء', 'done' => false],
                ],
            ]);

            ReminderLog::create([
                'care_reminder_id' => $rem1->id,
                'user_id' => $patient->id,
                'notes' => 'تم تنظيف الجرح وتغيير الضمادة بنجاح دون ألم.',
                'completed_at' => now()->subHours(6),
            ]);
            ReminderLog::create([
                'care_reminder_id' => $rem2->id,
                'user_id' => $patient->id,
                'dose_key' => 'morning',
                'notes' => 'جرعة الصباح',
                'completed_at' => now()->subHours(4),
            ]);

            // Emergency Contacts
            EmergencyContact::create([
                'user_id' => $patient->id,
                'name' => 'د. أحمد',
                'relation' => 'طبيب العائلة المعتمد',
                'phone' => '+20 100 234 5678',
                'is_primary' => true,
            ]);
            EmergencyContact::create([
                'user_id' => $patient->id,
                'name' => 'هيئة الإسعاف المصرية',
                'relation' => 'طوارئ قومية (متاح 24/7 مجاناً)',
                'phone' => '123',
                'is_primary' => false,
            ]);

            // Consultations
            $ahlMasr = Hospital::where('hotline', '16863')->first();
            Consultation::create([
                'user_id' => $patient->id,
                'burn_scan_id' => $scan1->id,
                'hospital_id' => $ahlMasr?->id,
                'patient_notes' => 'أشعر بتحسن ولكن أرغب في التأكد من موعد إيقاف الشاش الفازليني.',
                'urgency' => 'normal',
                'status' => 'reviewed',
                'admin_reply' => 'الحالة ممتازة؛ يمكن الاستمرار على الشاش الفازليني 3 أيام إضافية ثم الاكتفاء بالمرهم المرطب.',
                'responded_by' => $doctor->id,
                'responded_at' => now()->subDay(),
            ]);

            Consultation::create([
                'user_id' => $patient2->id,
                'burn_scan_id' => $criticalScan->id,
                'hospital_id' => $ahlMasr?->id,
                'patient_notes' => 'يوجد تورم خفيف حول الخد وأنا مريضة سكري، أرجو المراجعة العاجلة.',
                'urgency' => 'critical',
                'status' => 'pending',
            ]);

            // Notifications
            AppNotification::create([
                'user_id' => $patient->id,
                'title' => 'رد الطبيب على استشارتك',
                'body' => 'راجع د. كريم عبد الرحمن تقرير حرق الساعد واليد اليسرى وأضاف توصيات المتابعة.',
                'type' => 'consultation',
                'is_read' => false,
            ]);
            AppNotification::create([
                'user_id' => $patient->id,
                'title' => 'تذكير تغيير الضمادة المسائي',
                'body' => 'حان موعد تطهير الجرح وتغيير الضمادة المسائية مع مرهم ميبو.',
                'type' => 'reminder',
                'is_read' => false,
            ]);
        }

        // Ensure admin reference exists cleanly
        unset($admin, $scan2);
    }
}
