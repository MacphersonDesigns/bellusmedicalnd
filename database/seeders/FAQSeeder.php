<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FAQ;

class FAQSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Bellus Facial

        // FAQ::create([
        //     'service_id' => 13921,
        //     'question' => 'Who is a good candidate for Body Shaping?',
        //     'answer' => 'Body Shaping is suitable for individuals looking to tighten and contour their skin without surgery, particularly those with mild to moderate skin laxity.'
        // ]);

        // FAQ::create([
        //     'service_id' => 13921,
        //     'question' => 'When will I see the results of Body Shaping?',
        //     'answer' => 'While some immediate improvements may be noticeable, the most significant results typically become evident around 3 months following the last treatment session.'
        // ]);

        // FAQ::create([
        //     'service_id' => 13921,
        //     'question' => 'How long do the results of Body Shaping last?',
        //     'answer' => 'Results from Body Shaping treatments can last for several months to years, depending on individual factors such as age, lifestyle, and skincare routine.'
        // ]);

        // FAQ::create([
        //     'service_id' => 13921,
        //     'question' => 'Is there any downtime or side effects associated with Body Shaping?',
        //     'answer' => 'Body Shaping is a non-invasive procedure with no downtime. The client may experience mild redness or swelling, which usually resolves within a few hours.'
        // ]);

        // FAQ::create([
        //     'service_id' => 13921,
        //     'question' => 'What should I do before and after Body Shaping treatment?',
        //     'answer' => 'Before your Body Shaping treatment, it’s essential to stay hydrated and avoid excessive sun exposure. Afterward, maintaining a healthy lifestyle and skincare routine can prolong the results.'
        // ]);

        // FAQ::create([
        //     'service_id' => 13921,
        //     'question' => 'What can I expect during Body Shaping treatment?',
        //     'answer' => 'During a Body Shaping session, you’ll feel a warming sensation as the RF energy penetrates the skin. In most cases, the procedure is painless and takes 30-60 minutes, depending on the area treated.'
        // ]);
        // FAQ::create([
        //     'service_id' => 13936, 
        //     'question' => 'Who is a good candidate for microneedling with radiofrequency?', 
        //     'answer' => 'Ideal candidates include individuals seeking skin rejuvenation and improvement in fine lines, acne scars, enlarged pores, and stretch marks.'
        // ]);

        // FAQ::create([
        //     'service_id' => 13936, 
        //     'question' => 'When will I see the results of microneedling with radiofrequency?', 
        //     'answer' => 'Most clients experience improvements after just one session, but we recommend a series of sessions to achieve optimal results.'
        // ]);

        // FAQ::create([
        //     'service_id' => 13936, 
        //     'question' => 'How long do results from Microneedling with radiofrequency last?', 
        //     'answer' => 'Results can last several months to a year or more, depending on individual factors and skincare maintenance.'
        // ]);

        // FAQ::create([
        //     'service_id' => 13936, 
        //     'question' => 'Are there any downtime or side effects associated with Microneedling with radiofrequency?', 
        //     'answer' => 'Mild redness and swelling might appear but usually subside within a few days. You can cover any redness with makeup.'
        // ]);

        // FAQ::create([
        //     'service_id' => 13936, 
        //     'question' => 'What should I do before and after microneedling with radiofrequency treatment?', 
        //     'answer' => 'Before the treatment, avoid sun exposure and discontinue certain skincare products. Afterward, follow post-care instructions provided by your practitioner.'
        // ]);

        // FAQ::create([
        //     'service_id' => 13936, 
        //     'question' => 'What can I expect during the microneedling with radiofrequency treatment?', 
        //     'answer' => 'You may experience a mild, tolerable sensation during the procedure as the device creates micro-injuries and delivers radiofrequency energy. A topical numbing cream is commonly applied to provide comfort during the session.'
        // ]);

        // // Example from your previous FAQ (Body Shaping)
        // FAQ::create([
        //     'service_id' => 13921,
        //     'question' => 'What can I expect during Body Shaping treatment?',
        //     'answer' => 'During a Body Shaping session, you’ll feel a warming sensation as the RF energy penetrates the skin. In most cases, the procedure is painless and takes 30-60 minutes, depending on the area treated.'
        // ]);
        FAQ::create([
            'service_id' => 13946, 
            'question' => 'Who is a good candidate for Microneedling with PRF?', 
            'answer' => 'Individuals with acne scars, aging signs, and uneven skin texture seeking improvement in their skin’s appearance are good candidates.'
        ]);

        FAQ::create([
            'service_id' => 13946, 
            'question' => 'When will I see the results from Microneedling with PRF?', 
            'answer' => 'Visible improvements can typically occur within a few weeks after treatment, with results improving as the skin continues to heal.'
        ]);

        FAQ::create([
            'service_id' => 13946, 
            'question' => 'How long do results from Microneedling with PRF last?', 
            'answer' => 'Results can last several months, but this may vary. There may be a need for multiple treatments to achieve optimal results.'
        ]);

        FAQ::create([
            'service_id' => 13946, 
            'question' => 'Is there any downtime or side effects from microneedling with PRF?', 
            'answer' => 'The treatment site may experience temporary redness, swelling, or bruising, and minimal downtime is necessary.'
        ]);

        FAQ::create([
            'service_id' => 13946, 
            'question' => 'What should I do before and after this treatment?', 
            'answer' => 'Before Microneedling with PRF, avoid the sun, stop using retinoids and anti-inflammatories for a week, and hydrate well. Post-treatment, shield skin from the sun, use gentle skincare, skip makeup for 24 hours, and avoid heavy exercise and heat for 48 hours to enhance healing and outcomes.'
        ]);

        FAQ::create([
            'service_id' => 13946, 
            'question' => 'What can I expect during this treatment?', 
            'answer' => 'During Microneedling with PRF, you will experience mild discomfort as fine needles puncture the skin. Then, PRF is applied to promote healing.'
        ]);
    }
}
