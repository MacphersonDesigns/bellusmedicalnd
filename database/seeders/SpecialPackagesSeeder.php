<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SpecialPackage;

class SpecialPackagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        SpecialPackage::create([
            'service_id' => 13942, 
            'package_name' => 'BioRegenesis Microneedling',
            'sub_point1' => 'BioRegenesis Microneedling Single: $750 (includes one-month Biojuve Kit)',
            'sub_point2' => 'Ultimate BioRegenesis Microneedling Package: $2250 (recommended for ultimate results, includes complete Biojuve system)',
            'description' => 'Experience the cutting-edge of skin rejuvenation with BioRegenesis Microneedling. This advanced treatment combines Microneedling with the regenerative properties of Platelet-Rich Fibrin (PRF) and Biojuve to stimulate collagen production, improve skin texture, and enhance overall skin health. By creating controlled micro-injuries, BioRegenesis Microneedling promotes natural healing and renewal, resulting in smoother, firmer, and more radiant skin. This innovative therapy delivers noticeable, long-lasting results with minimal downtime and is ideal for reducing fine lines, wrinkles, acne scars, and pigmentation. Rejuvenate your skin from within and rediscover a youthful, glowing complexion with BioRegenesis Microneedling. Add $50 for Radiofrequency per treatment.'
        ]);

        SpecialPackage::create([
            'service_id' => 13942, 
            'package_name' => 'BioGlow Microneedling',
            'sub_point1' => 'BioGlow Microneedling Single: $425 (includes 1 month Biojuve Kit)',
            'sub_point2' => 'Ultimate BioGlow 3 Session Package: $1275 (includes complete Biojuve system)',
            'description' => 'Unlock the secret to luminous skin with BioGlow Microneedling. This innovative treatment merges the precision of microneedling with the powerful rejuvenating effects of Biojuve. By creating microchannels in the skin, BioGlow Microneedling stimulates natural collagen production and enhances the absorption of Biojuve’s advanced bioactive compounds. The result is dramatically improved skin texture, firmness, and radiance. This treatment restores your complexion from within and is perfect for addressing fine lines, wrinkles, acne scars, and uneven skin tone. Experience the ultimate in skin rejuvenation and reveal a brighter, more youthful glow with BioGlow Microneedling. Add $50 for Radiofrequency per treatment.'
        ]);

       

        SpecialPackage::create([
            'service_id' => 13944, 
            'package_name' => 'Bellus TotalGlow Package',
            'sub_point1' => 'Base price starts at: $1925',
            'sub_point2' => 'Services are spread over two to three visits.',
            'description' => 'Experience the pinnacle of skin care with the Bellus TotalGlow Package. This luxurious treatment plan combines the power of Jeuveau tox, VI chemical peels, microneedling, dermal filler, and a specialized pigment correction skincare line to deliver unparalleled skin rejuvenation. Each component of the Bellus TotalGlow Package is meticulously designed to enhance your natural beauty, improve skin texture, and restore a youthful glow. Services need to be spread over two to three visits. The base package includes: 
            - 30 units Jeuveau Tox: Smooth fine lines and wrinkles for a refreshed, youthful appearance.
            - 1 VI Chemical Peel: Exfoliates and renews your skin, revealing a brighter, more even complexion.
            - 1 Microneedling: Creates microchannels to stimulate collagen production, firming and tightening your skin.
            - 2 syringes of Dermal Filler: Restore volume and contour for a naturally lifted look.
            - 3 month Rx Pigment Correction Skincare System: Target and correct pigmentation issues for a flawless finish.'
        ]);

        SpecialPackage::create([
            'service_id' => 13946, 
            'package_name' => 'LadyLIFT Total Package',
            'sub_point1' => 'Price starts at: $3900',
            'sub_point2' => 'Base Package includes',
            'description' => 'Experience the pinnacle of intimate wellness with the LadyLIFT Total Package. This comprehensive treatment plan combines the advanced LadyLIFT vaginal rejuvenation procedure with PRF (Platelet-Rich Fibrinogen) vaginal rejuvenation injections to deliver exceptional results. 
            
            LadyLIFT Vaginal Rejuvenation: Using state-of-the-art laser technology, LadyLIFT rejuvenates the vaginal tissues, enhancing elasticity, moisture, and overall tone. This treatment effectively addresses issues such as vaginal laxity, urinary incontinence, dryness, and discomfort, providing a renewed sense of confidence and well-being.

            ● PRF Vaginal Rejuvenation Injections: PRF injections harness your body’s natural healing powers to stimulate collagen production and improve tissue health. These injections further enhance the effects of the LadyLIFT treatment, promoting long-lasting rejuvenation and vitality.

            ● The LadyLIFT Total Package is designed to restore and enhance intimate health, offering a holistic approach to vaginal rejuvenation. Enjoy improved comfort, function, and confidence with this all-encompassing treatment. Rediscover your intimate wellness with the LadyLIFT Total Package.'
        ]);
    }
}
