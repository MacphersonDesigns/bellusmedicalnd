<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BenefitsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Example of a service_id, assuming service 1 is Bellus Facials
        // $service_id = 13920;

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Improved skin texture'],
        //     ['service_id' => $service_id, 'benefit' => 'Enhanced skin tone and clarity'],
        //     ['service_id' => $service_id, 'benefit' => 'Deep cleansing and extraction'],
        //     ['service_id' => $service_id, 'benefit' => 'Increased hydration & moisture retention'],
        //     ['service_id' => $service_id, 'benefit' => 'Reduction of fine lines and wrinkles'],
        //     ['service_id' => $service_id, 'benefit' => 'Stimulation of collagen production'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimized appearance of pores'],
        //     ['service_id' => $service_id, 'benefit' => 'Calming of irritated skin'],
        //     ['service_id' => $service_id, 'benefit' => 'Rejuvenated, radiant complexion'],
        //     ['service_id' => $service_id, 'benefit' => 'Customizable treatments for individual skin needs'],
        // ]);
        // $service_id = 13921;

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Tightened and lifted skin'],
        //     ['service_id' => $service_id, 'benefit' => 'Improved body contours'],
        //     ['service_id' => $service_id, 'benefit' => 'Enhanced skin texture and tone'],
        //     ['service_id' => $service_id, 'benefit' => 'No downtime or recovery period is required'],
        //     ['service_id' => $service_id, 'benefit' => 'Suitable for all skin types'],
        //     ['service_id' => $service_id, 'benefit' => 'Reduced appearance of cellulite'],
        //     ['service_id' => $service_id, 'benefit' => 'Stimulated collagen production'],
        //     ['service_id' => $service_id, 'benefit' => 'Non-invasive and painless procedure'],
        //     ['service_id' => $service_id, 'benefit' => 'Long-lasting results'],
        //     ['service_id' => $service_id, 'benefit' => 'Customizable treatment plans tailored to individual needs'],
        // ]);
        // $service_id = 13922;

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Enhances skin tone and texture'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimize the appearance of fine lines and wrinkles'],
        //     ['service_id' => $service_id, 'benefit' => 'Diminishes acne breakouts and scars'],
        //     ['service_id' => $service_id, 'benefit' => 'Fades hyperpigmentation and sunspots'],
        //     ['service_id' => $service_id, 'benefit' => 'Stimulates collagen production for increased firmness'],
        //     ['service_id' => $service_id, 'benefit' => 'Illuminates overall skin radiance'],
        //     ['service_id' => $service_id, 'benefit' => 'Convenient and quick procedure'],
        //     ['service_id' => $service_id, 'benefit' => 'Suitable for various skin types and concerns'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimal downtime'],
        //     ['service_id' => $service_id, 'benefit' => 'Long-lasting, rejuvenated results'],
        // ]);
        // $service_id = 13923; // The service ID you want to associate the benefits with.

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Non-surgical and minimally invasive'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimal to no downtime'],
        //     ['service_id' => $service_id, 'benefit' => 'Long-term improvement'],
        //     ['service_id' => $service_id, 'benefit' => 'Reduces excessive fat'],
        //     ['service_id' => $service_id, 'benefit' => 'Can improve severe acne conditions'],
        //     ['service_id' => $service_id, 'benefit' => 'No need for incisions or anesthesia'],
        //     ['service_id' => $service_id, 'benefit' => 'Immediate results'],
        //     ['service_id' => $service_id, 'benefit' => 'Stimulates new collagen formation'],
        //     ['service_id' => $service_id, 'benefit' => 'Tightens and refines the skin'],
        //     ['service_id' => $service_id, 'benefit' => 'Safe and effective for various body areas'],
        // ]);


        // $service_id = 13924; // The service ID you want to associate the benefits with.

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Minimally invasive with no incisions'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimal to no downtime'],
        //     ['service_id' => $service_id, 'benefit' => 'Long-term collagen regeneration'],
        //     ['service_id' => $service_id, 'benefit' => 'Suitable for under eye, cheeks, chin, and neck'],
        //     ['service_id' => $service_id, 'benefit' => 'Progressive improvements over several months'],
        //     ['service_id' => $service_id, 'benefit' => 'No anesthesia required'],
        //     ['service_id' => $service_id, 'benefit' => 'Immediate improvement in skin tightness'],
        //     ['service_id' => $service_id, 'benefit' => 'Reduction of excess facial fat'],
        //     ['service_id' => $service_id, 'benefit' => 'Quick return to daily activities'],
        //     ['service_id' => $service_id, 'benefit' => 'Safe and effective for various skin types'],
        // ]);

        // $service_id = 13925; // The service ID

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Restores facial volume'],
        //     ['service_id' => $service_id, 'benefit' => 'Smooths out wrinkles and fine lines'],
        //     ['service_id' => $service_id, 'benefit' => 'Enhances lip fullness'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimizes the appearance of scars'],
        //     ['service_id' => $service_id, 'benefit' => 'Provides a more youthful appearance'],
        //     ['service_id' => $service_id, 'benefit' => 'Non-surgical and minimally invasive'],
        //     ['service_id' => $service_id, 'benefit' => 'Quick procedure with minimal downtime'],
        //     ['service_id' => $service_id, 'benefit' => 'Long-lasting results'],
        //     ['service_id' => $service_id, 'benefit' => 'Customizable treatment options'],
        //     ['service_id' => $service_id, 'benefit' => 'Boosts collagen production'],
        // ]);

        // $service_id = 13926; // Service ID for the PRF service

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Stimulates hair follicle regeneration'],
        //     ['service_id' => $service_id, 'benefit' => 'Improves hair thickness and density'],
        //     ['service_id' => $service_id, 'benefit' => 'Enhances overall hair health'],
        //     ['service_id' => $service_id, 'benefit' => 'Customized treatment for your specific needs'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimal to no downtime'],
        //     ['service_id' => $service_id, 'benefit' => 'Non-invasive and safe procedure'],
        //     ['service_id' => $service_id, 'benefit' => 'It can be used for various areas of hair loss'],
        //     ['service_id' => $service_id, 'benefit' => 'Long-lasting results with maintenance'],
        //     ['service_id' => $service_id, 'benefit' => 'Natural-looking hair regrowth'],
        //     ['service_id' => $service_id, 'benefit' => 'Boosts self-confidence'],
        // ]);

        // $service_id = 13929; 

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Safe and permanent hair removal'],
        //     ['service_id' => $service_id, 'benefit' => 'Precision targeting of specific areas'],
        //     ['service_id' => $service_id, 'benefit' => 'Effective for head-to-toe treatment'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimal discomfort during the procedure'],
        //     ['service_id' => $service_id, 'benefit' => 'Quick sessions with no downtime'],
        //     ['service_id' => $service_id, 'benefit' => 'Long-lasting results'],
        //     ['service_id' => $service_id, 'benefit' => 'Precision targeting of hair follicles'],
        //     ['service_id' => $service_id, 'benefit' => 'Improved skin texture and appearance'],
        //     ['service_id' => $service_id, 'benefit' => 'Reduced ingrown hairs'],
        //     ['service_id' => $service_id, 'benefit' => 'Enhanced self-esteem']
        // ]);

        // $service_id = 13928; // Service ID for the new service

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Kills acne-causing bacteria'],
        //     ['service_id' => $service_id, 'benefit' => 'Reduces inflammation'],
        //     ['service_id' => $service_id, 'benefit' => 'Stimulates collagen production'],
        //     ['service_id' => $service_id, 'benefit' => 'Improves skin texture'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimizes acne scars'],
        //     ['service_id' => $service_id, 'benefit' => 'Non-invasive and painless'],
        //     ['service_id' => $service_id, 'benefit' => 'Suitable for various skin types'],
        //     ['service_id' => $service_id, 'benefit' => 'A quick and convenient procedure'],
        //     ['service_id' => $service_id, 'benefit' => 'Visible results in a few sessions'],
        //     ['service_id' => $service_id, 'benefit' => 'Long-lasting improvement']
        // ]);

        // $service_id = 13930;

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Reduces fine lines and wrinkles'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimizes sunspots and age spots'],
        //     ['service_id' => $service_id, 'benefit' => 'Improves skin texture and tone'],
        //     ['service_id' => $service_id, 'benefit' => 'Enhances collagen production'],
        //     ['service_id' => $service_id, 'benefit' => 'Reduces redness and rosacea'],
        //     ['service_id' => $service_id, 'benefit' => 'Non-invasive and minimal downtime'],
        //     ['service_id' => $service_id, 'benefit' => 'Suitable for various skin types'],
        //     ['service_id' => $service_id, 'benefit' => 'Quick and convenient sessions'],
        //     ['service_id' => $service_id, 'benefit' => 'Long-lasting results'],
        //     ['service_id' => $service_id, 'benefit' => 'Boosts overall skin radiance']
        // ]);

        // $service_id = 13931; // Service ID for the new service

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Reduction of spider veins and vascular lesions'],
        //     ['service_id' => $service_id, 'benefit' => 'Non-invasive with minimal discomfort'],
        //     ['service_id' => $service_id, 'benefit' => 'Safe for use on both face and body'],
        //     ['service_id' => $service_id, 'benefit' => 'Long-lasting results with proper maintenance'],
        //     ['service_id' => $service_id, 'benefit' => 'Enhanced skin clarity and complexion'],
        //     ['service_id' => $service_id, 'benefit' => 'Improved overall skin tone and texture'],
        //     ['service_id' => $service_id, 'benefit' => 'Quick treatment sessions with no downtime'],
        //     ['service_id' => $service_id, 'benefit' => 'Customizable treatment plans tailored to individual needs'],
        //     ['service_id' => $service_id, 'benefit' => 'Boosted confidence and self-esteem'],
        //     ['service_id' => $service_id, 'benefit' => 'Expert care provided by trained professionals']
        // ]);
        // $service_id = 13932; // Service ID for the new service

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Alleviation of vaginal dryness'],
        //     ['service_id' => $service_id, 'benefit' => 'Reduction of itching and burning sensations'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimization of urinary incontinence'],
        //     ['service_id' => $service_id, 'benefit' => 'Reduction of HPV symptoms'],
        //     ['service_id' => $service_id, 'benefit' => 'Enhanced vaginal lubrication'],
        //     ['service_id' => $service_id, 'benefit' => 'Improved sexual function'],
        //     ['service_id' => $service_id, 'benefit' => 'Tightening of vaginal tissues'],
        //     ['service_id' => $service_id, 'benefit' => 'Treatment of vaginal atrophy'],
        //     ['service_id' => $service_id, 'benefit' => 'Management of cysts'],
        //     ['service_id' => $service_id, 'benefit' => 'Overall rejuvenation and wellness']
        // ]);

        // $service_id = 13933; // Service ID for the new service

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Enhances natural lash curl and brow shape'],
        //     ['service_id' => $service_id, 'benefit' => 'Creates a fuller, more defined look'],
        //     ['service_id' => $service_id, 'benefit' => 'Results last 6-8 weeks'],
        //     ['service_id' => $service_id, 'benefit' => 'Immediate visible results'],
        //     ['service_id' => $service_id, 'benefit' => 'Low-maintenance beauty solution'],
        //     ['service_id' => $service_id, 'benefit' => 'Suitable for most individuals'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimal downtime'],
        //     ['service_id' => $service_id, 'benefit' => 'Safe and non-invasive'],
        //     ['service_id' => $service_id, 'benefit' => 'It can be combined with tinting for added definition'],
        //     ['service_id' => $service_id, 'benefit' => 'Improves overall facial appearance']
        // ]);

        // $service_id = 13934; // Service ID for the new service

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Regulates appetite'],
        //     ['service_id' => $service_id, 'benefit' => 'Improves metabolism'],
        //     ['service_id' => $service_id, 'benefit' => 'Promotes sustainable weight loss'],
        //     ['service_id' => $service_id, 'benefit' => 'Supervised by experienced medical providers'],
        //     ['service_id' => $service_id, 'benefit' => 'Personalized care and support'],
        //     ['service_id' => $service_id, 'benefit' => 'Treats various problem areas'],
        //     ['service_id' => $service_id, 'benefit' => 'Quick onset of results'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimal downtime'],
        //     ['service_id' => $service_id, 'benefit' => 'Long-lasting results with maintenance'],
        //     ['service_id' => $service_id, 'benefit' => 'Enhances overall health and well-being']
        // ]);

        // $service_id = 13935;

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Reduces fine lines and wrinkles'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimizes the appearance of scars'],
        //     ['service_id' => $service_id, 'benefit' => 'Improves skin\'s texture and tone'],
        //     ['service_id' => $service_id, 'benefit' => 'Helps with acne and acne scars'],
        //     ['service_id' => $service_id, 'benefit' => 'Promotes even skin pigmentation'],
        //     ['service_id' => $service_id, 'benefit' => 'Encourages collagen production'],
        //     ['service_id' => $service_id, 'benefit' => 'Enhances skin\'s elasticity'],
        //     ['service_id' => $service_id, 'benefit' => 'Reduces pore size'],
        //     ['service_id' => $service_id, 'benefit' => 'Smooths rough skin'],
        //     ['service_id' => $service_id, 'benefit' => 'Leaves your skin feeling refreshed']
        // ]);

        // $service_id = 13936; // Service ID for the new service

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Stimulates collagen growth'],
        //     ['service_id' => $service_id, 'benefit' => 'Tightens and tones the skin'],
        //     ['service_id' => $service_id, 'benefit' => 'Improves skin texture and elasticity'],
        //     ['service_id' => $service_id, 'benefit' => 'Reduces fine lines and wrinkles'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimizes the appearance of acne scars'],
        //     ['service_id' => $service_id, 'benefit' => 'Shrinks enlarged pores'],
        //     ['service_id' => $service_id, 'benefit' => 'Fades stretch marks'],
        //     ['service_id' => $service_id, 'benefit' => 'Suitable for face and body'],
        //     ['service_id' => $service_id, 'benefit' => 'Non-invasive with minimal downtime'],
        //     ['service_id' => $service_id, 'benefit' => 'Long-lasting results']
        // ]);

        // $service_id = 13937; // Service ID for the new service

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Reduces the appearance of acne scars'],
        //     ['service_id' => $service_id, 'benefit' => 'Enhances skin texture and tone'],
        //     ['service_id' => $service_id, 'benefit' => 'Promotes collagen and elastin production'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimizes fine lines and wrinkles'],
        //     ['service_id' => $service_id, 'benefit' => 'Improves skin hydration'],
        //     ['service_id' => $service_id, 'benefit' => 'Diminishes the look of enlarged pores'],
        //     ['service_id' => $service_id, 'benefit' => 'Assists in the absorption of skincare products'],
        //     ['service_id' => $service_id, 'benefit' => 'The product is suitable for use on all skin types'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimal downtime compared to more invasive procedures'],
        //     ['service_id' => $service_id, 'benefit' => 'Offers a natural approach to skin rejuvenation']
        // ]);

        // $service_id = 13938; // Service ID for the new service

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Reduced appearance of wrinkles and fine lines'],
        //     ['service_id' => $service_id, 'benefit' => 'Quick and convenient treatment'],
        //     ['service_id' => $service_id, 'benefit' => 'Natural-looking results'],
        //     ['service_id' => $service_id, 'benefit' => 'Safe and FDA-approved'],
        //     ['service_id' => $service_id, 'benefit' => 'Customizable to individual needs'],
        //     ['service_id' => $service_id, 'benefit' => 'Non-surgical and minimally invasive'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimal to no downtime'],
        //     ['service_id' => $service_id, 'benefit' => 'Boosted self-confidence'],
        //     ['service_id' => $service_id, 'benefit' => 'Suitable for various skin types'],
        //     ['service_id' => $service_id, 'benefit' => 'Long-term prevention of new wrinkles']
        // ]);

        // $service_id = 13939; // Service ID for the new service

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Stimulates collagen production'],
        //     ['service_id' => $service_id, 'benefit' => 'Improves skin texture and tone'],
        //     ['service_id' => $service_id, 'benefit' => 'Reduces fine lines and wrinkles'],
        //     ['service_id' => $service_id, 'benefit' => 'Promotes hair growth and thickness'],
        //     ['service_id' => $service_id, 'benefit' => 'Alleviates joint pain and inflammation'],
        //     ['service_id' => $service_id, 'benefit' => 'Enhances joint mobility'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimal downtime'],
        //     ['service_id' => $service_id, 'benefit' => 'Low risk of allergic reactions'],
        //     ['service_id' => $service_id, 'benefit' => 'Non-surgical and minimally invasive'],
        //     ['service_id' => $service_id, 'benefit' => 'Long-lasting results']
        // ]);
        
        // $service_id = 13940; // Service ID for the new service

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Tightens loose or sagging skin'],
        //     ['service_id' => $service_id, 'benefit' => 'Stimulates collagen production'],
        //     ['service_id' => $service_id, 'benefit' => 'Reduces wrinkles and fine lines'],
        //     ['service_id' => $service_id, 'benefit' => 'Improves skin texture and tone'],
        //     ['service_id' => $service_id, 'benefit' => 'Non-invasive and virtually painless'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimal downtime'],
        //     ['service_id' => $service_id, 'benefit' => 'Suitable for various skin types'],
        //     ['service_id' => $service_id, 'benefit' => 'Long-lasting results'],
        //     ['service_id' => $service_id, 'benefit' => 'Quick and convenient sessions'],
        //     ['service_id' => $service_id, 'benefit' => 'Enhances the overall facial appearance']
        // ]);

        // $service_id = 13941; // Service ID for the new service

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Enhanced sexual function'],
        //     ['service_id' => $service_id, 'benefit' => 'Increased libido'],
        //     ['service_id' => $service_id, 'benefit' => 'Improved blood flow'],
        //     ['service_id' => $service_id, 'benefit' => 'Increased sensitivity'],
        //     ['service_id' => $service_id, 'benefit' => 'Natural rejuvenation'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimally invasive procedure'],
        //     ['service_id' => $service_id, 'benefit' => 'Quick recovery time'],
        //     ['service_id' => $service_id, 'benefit' => 'Long-lasting results'],
        //     ['service_id' => $service_id, 'benefit' => 'Reduced discomfort during intercourse'],
        //     ['service_id' => $service_id, 'benefit' => 'Boosted confidence and satisfaction']
        // ]);

        // $service_id = 13943; // Service ID for the new service

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Removes hair from the root'],
        //     ['service_id' => $service_id, 'benefit' => 'Leaves skin smooth and soft'],
        //     ['service_id' => $service_id, 'benefit' => 'It lasts longer than shaving'],
        //     ['service_id' => $service_id, 'benefit' => 'Reduces hair growth over time'],
        //     ['service_id' => $service_id, 'benefit' => 'Exfoliates dead skin cells'],
        //     ['service_id' => $service_id, 'benefit' => 'Suitable for large and small areas'],
        //     ['service_id' => $service_id, 'benefit' => 'Immediate results'],
        //     ['service_id' => $service_id, 'benefit' => 'Minimal side effects'],
        //     ['service_id' => $service_id, 'benefit' => 'It can be customized for sensitive skin'],
        //     ['service_id' => $service_id, 'benefit' => 'Cost-effective compared to other hair removal methods']
        // ]);
        // $service_id = 13944; // Service ID for the IV Therapy service

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Boosts hydration levels'],
        //     ['service_id' => $service_id, 'benefit' => 'Replenishes essential vitamins and minerals'],
        //     ['service_id' => $service_id, 'benefit' => 'Enhances energy and stamina'],
        //     ['service_id' => $service_id, 'benefit' => 'Supports immune function'],
        //     ['service_id' => $service_id, 'benefit' => 'Promotes detoxification'],
        //     ['service_id' => $service_id, 'benefit' => 'Improves skin health and appearance'],
        //     ['service_id' => $service_id, 'benefit' => 'Reduces fatigue and stress'],
        //     ['service_id' => $service_id, 'benefit' => 'Aids in muscle recovery'],
        //     ['service_id' => $service_id, 'benefit' => 'Improves mental clarity and focus'],
        //     ['service_id' => $service_id, 'benefit' => 'Provides a quick and convenient solution for nutrient replenishment']
        // ]);

        // $service_id = 13945;

        // DB::table('service_benefits')->insert([
        //     ['service_id' => $service_id, 'benefit' => 'Increases energy levels'],
        //     ['service_id' => $service_id, 'benefit' => 'Improves muscle mass and strength'],
        //     ['service_id' => $service_id, 'benefit' => 'Enhances libido and sexual performance'],
        //     ['service_id' => $service_id, 'benefit' => 'Improves mood and reduces symptoms of depression'],
        //     ['service_id' => $service_id, 'benefit' => 'Boosts cognitive function and memory'],
        //     ['service_id' => $service_id, 'benefit' => 'Promotes fat loss and lean body mass'],
        //     ['service_id' => $service_id, 'benefit' => 'Increases bone density and strength'],
        //     ['service_id' => $service_id, 'benefit' => 'Improves sleep quality'],
        //     ['service_id' => $service_id, 'benefit' => 'Enhances overall vitality and well-being'],
        //     ['service_id' => $service_id, 'benefit' => 'Supports cardiovascular health']
        // ]);


        $service_id = 13946;

        DB::table('service_benefits')->insert([
            ['service_id' => $service_id, 'benefit' => 'Reduces acne scars and hyperpigmentation'],
            ['service_id' => $service_id, 'benefit' => 'Enhances skin texture and tone'],
            ['service_id' => $service_id, 'benefit' => 'Promotes collagen and elastin production'],
            ['service_id' => $service_id, 'benefit' => 'Wrinkles and fine lines reduction'],
            ['service_id' => $service_id, 'benefit' => 'Improves skin hydration and firmness'],
            ['service_id' => $service_id, 'benefit' => 'Decreases pore size'],
            ['service_id' => $service_id, 'benefit' => 'Aids in the healing of sun damage'],
            ['service_id' => $service_id, 'benefit' => 'Offers natural-looking results'],
            ['service_id' => $service_id, 'benefit' => 'Minimal downtime compared to more invasive procedures'],
            ['service_id' => $service_id, 'benefit' => 'Safe for most skin types'],
        ]);  
    }
}
