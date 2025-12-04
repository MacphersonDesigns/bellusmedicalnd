<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CmsPage;


class CmsPageController extends Controller
{
    public function editHome()
    {
        $cmsPage = \App\Models\CmsPage::where('slug', 'home')->firstOrFail();

        $decodedContent = json_decode($cmsPage->content ?? '{}', true);

        $pageData = (object)[
            'pageTabTitle' => 'Edit Home Page',
            'pageName' => 'Edit Home Page',
            'showTableInfo' => false,
        ];

        return view('admin.cms.home', compact('cmsPage', 'decodedContent', 'pageData'));
    }

    public function updateHome(Request $request, CmsPage $cmsPage)
    {
        try{

            $content = $cmsPage->content ? json_decode($cmsPage->content, true) : [];

            $content = array_merge($content, [
                'banner_heading' => $request->input('banner_heading'),
                'banner_paragraph' => $request->input('banner_paragraph'),
                'banner_button_text_1' => $request->input('banner_button_text_1'),
                'banner_button_text_2' => $request->input('banner_button_text_2'),
                'banner_button_link_1' => $request->input('banner_button_link_1'),
                'banner_button_link_2' => $request->input('banner_button_link_2'),
                'rejuvenation_treatments_heading' => $request->input('rejuvenation_treatments_heading'),
                'rejuvenation_treatments_heading_second' => $request->input('rejuvenation_treatments_heading_second'),
                'rejuvenation_treatments_paragraph' => $request->input('rejuvenation_treatments_paragraph'),
                'rejuvenation_treatments_button_text' => $request->input('rejuvenation_treatments_button_text'),
                'rejuvenation_treatments_button_link' => $request->input('rejuvenation_treatments_button_link'),
                'discover_the_bellus_heading' => $request->input('discover_the_bellus_heading'),
                'discover_the_bellus_paragraph' => $request->input('discover_the_bellus_paragraph'),
                'discover_the_bellus_point_1' => $request->input('discover_the_bellus_point_1'),
                'discover_the_bellus_point_2' => $request->input('discover_the_bellus_point_2'),
                'discover_the_bellus_point_3' => $request->input('discover_the_bellus_point_3'),
                'discover_the_bellus_point_4' => $request->input('discover_the_bellus_point_4'),
                'discover_the_bellus_point_5' => $request->input('discover_the_bellus_point_5'),
                'discover_the_bellus_point_6' => $request->input('discover_the_bellus_point_6'),
                'discover_the_bellus_paragraph_1' => $request->input('discover_the_bellus_paragraph_1'),
                'discover_the_bellus_button_text' => $request->input('discover_the_bellus_button_text'),
                'discover_the_bellus_button_link' => $request->input('discover_the_bellus_button_link'),
                'discover_the_bellus_button_heading' => $request->input('discover_the_bellus_button_heading'),
                'discover_the_bellus_button_text_1' => $request->input('discover_the_bellus_button_text_1'),
                'discover_the_bellus_button_link_1' => $request->input('discover_the_bellus_button_link_1'),
                'our_services_heading' => $request->input('our_services_heading'),
                'our_services_heading_2' => $request->input('our_services_heading_2'),
                'popular_procedures_heading' => $request->input('popular_procedures_heading'),
                'popular_procedures_heading_2' => $request->input('popular_procedures_heading_2'),
                'popular_procedures_paragraph' => $request->input('popular_procedures_paragraph'),
                'elevate_your_eauty_heading' => $request->input('elevate_your_eauty_heading'),
                'elevate_your_eauty_heading_2' => $request->input('elevate_your_eauty_heading_2'),
                'elevate_your_eauty_paragraph' => $request->input('elevate_your_eauty_paragraph'),
                'elevate_your_beauty_point_1' => $request->input('elevate_your_beauty_point_1'),
                'elevate_your_beauty_point_2' => $request->input('elevate_your_beauty_point_2'),
                'elevate_your_beauty_point_3' => $request->input('elevate_your_beauty_point_3'),
                'elevate_your_beauty_point_4' => $request->input('elevate_your_beauty_point_4'),
                'elevate_your_beauty_point_5' => $request->input('elevate_your_beauty_point_5'),
                'elevate_your_beauty_point_6' => $request->input('elevate_your_beauty_point_6'),
                'elevate_your_eauty_paragraph_1' => $request->input('elevate_your_eauty_paragraph_1'),
                'meet_our_team_heading' => $request->input('meet_our_team_heading'),
                'meet_our_team_heading_1' => $request->input('meet_our_team_heading_1'),
                'discover_your_perfect_heading' => $request->input('discover_your_perfect_heading'),
                'discover_your_perfect_button_text' => $request->input('discover_your_perfect_button_text'),
                'discover_your_perfect_button_link' => $request->input('discover_your_perfect_button_link'),
                'discover_your_perfect_paragraph' => $request->input('discover_your_perfect_paragraph'),
                'latest_news_heading' => $request->input('latest_news_heading'),
                'latest_news_button_text' => $request->input('latest_news_button_text'),
                'minot_premier_heading' => $request->input('minot_premier_heading'),
                'minot_premier_heading_1' => $request->input('minot_premier_heading_1'),
                'minot_premier_paragraph' => $request->input('minot_premier_paragraph'),
                'minot_premier_button_text' => $request->input('minot_premier_button_text'),
                'minot_premier_button_link' => $request->input('minot_premier_button_link'),
            ]);

            $cmsPage->update([
                'content' => json_encode($content),
                'meta_title' => $request->input('meta_title'),
                'meta_description' => $request->input('meta_description'),
            ]);

            if ($request->hasFile('banner_image')) {
                $cmsPage->clearMediaCollection('banner_image');
                $cmsPage->addMedia($request->file('banner_image'))->toMediaCollection('banner_image');
            }

            if ($request->hasFile('rejuvenation_treatments_image')) {
                $cmsPage->clearMediaCollection('rejuvenation_treatments_image');
                $cmsPage->addMedia($request->file('rejuvenation_treatments_image'))->toMediaCollection('rejuvenation_treatments_image');
            }

            if ($request->hasFile('discover_the_bellus_image')) {
                $cmsPage->clearMediaCollection('discover_the_bellus_image');
                $cmsPage->addMedia($request->file('discover_the_bellus_image'))->toMediaCollection('discover_the_bellus_image');
            }

            if ($request->hasFile('popular_procedures_image')) {
                $cmsPage->clearMediaCollection('popular_procedures_image');
                $cmsPage->addMedia($request->file('popular_procedures_image'))->toMediaCollection('popular_procedures_image');
            }

            if ($request->hasFile('discover_your_perfect_image')) {
                $cmsPage->clearMediaCollection('discover_your_perfect_image');
                $cmsPage->addMedia($request->file('discover_your_perfect_image'))->toMediaCollection('discover_your_perfect_image');
            }

            if ($request->hasFile('elevate_your_eauty_image_1')) {
                $cmsPage->clearMediaCollection('elevate_your_eauty_image_1');
                $cmsPage->addMedia($request->file('elevate_your_eauty_image_1'))->toMediaCollection('elevate_your_eauty_image_1');
            }

            if ($request->hasFile('elevate_your_eauty_image_2')) {
                $cmsPage->clearMediaCollection('elevate_your_eauty_image_2');
                $cmsPage->addMedia($request->file('elevate_your_eauty_image_2'))->toMediaCollection('elevate_your_eauty_image_2');
            }

            if ($request->hasFile('minot_premier_image_1')) {
                $cmsPage->clearMediaCollection('minot_premier_image_1');
                $cmsPage->addMedia($request->file('minot_premier_image_1'))->toMediaCollection('minot_premier_image_1');
            }

            if ($request->hasFile('minot_premier_image_2')) {
                $cmsPage->clearMediaCollection('minot_premier_image_2');
                $cmsPage->addMedia($request->file('minot_premier_image_2'))->toMediaCollection('minot_premier_image_2');
            }

            return redirect()->back()->with('success', 'CMS Page updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function editAbout()
    {
        $cmsPage = \App\Models\CmsPage::where('slug', 'about')->firstOrFail();

        $decodedContent = json_decode($cmsPage->content ?? '{}', true);

        $pageData = (object)[
            'pageTabTitle' => 'Edit About Page',
            'pageName' => 'Edit About Page',
            'showTableInfo' => false,
        ];

        return view('admin.cms.about', compact('cmsPage', 'decodedContent', 'pageData'));
    }

    public function updateAbout(Request $request, CmsPage $cmsPage)
    {
        try{

            $content = $cmsPage->content ? json_decode($cmsPage->content, true) : [];

            $content = array_merge($content, [
                'meet_our_team_heading' => $request->input('meet_our_team_heading'),
                'meet_our_team_heading_1' => $request->input('meet_our_team_heading_1'),
                'minot_premier_heading' => $request->input('minot_premier_heading'),
                'minot_premier_heading_1' => $request->input('minot_premier_heading_1'),
                'minot_premier_paragraph' => $request->input('minot_premier_paragraph'),
                'minot_premier_button_text' => $request->input('minot_premier_button_text'),
                'minot_premier_button_link' => $request->input('minot_premier_button_link'),
            ]);

            $cmsPage->update([
                'content' => json_encode($content),
                'meta_title' => $request->input('meta_title'),
                'meta_description' => $request->input('meta_description'),
            ]);

            if ($request->hasFile('banner_video')) {
                $cmsPage->clearMediaCollection('banner_video');
                $cmsPage->addMedia($request->file('banner_video'))->toMediaCollection('banner_video');
            }

            if ($request->hasFile('minot_premier_image_1')) {
                $cmsPage->clearMediaCollection('minot_premier_image_1');
                $cmsPage->addMedia($request->file('minot_premier_image_1'))->toMediaCollection('minot_premier_image_1');
            }

            if ($request->hasFile('minot_premier_image_2')) {
                $cmsPage->clearMediaCollection('minot_premier_image_2');
                $cmsPage->addMedia($request->file('minot_premier_image_2'))->toMediaCollection('minot_premier_image_2');
            }

            return redirect()->back()->with('success', 'CMS Page updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function editContact()
    {
        $cmsPage = \App\Models\CmsPage::where('slug', 'contact')->firstOrFail();

        $decodedContent = json_decode($cmsPage->content ?? '{}', true);

        $pageData = (object)[
            'pageTabTitle' => 'Edit Contact Page',
            'pageName' => 'Edit Contact Page',
            'showTableInfo' => false,
        ];

        return view('admin.cms.contact', compact('cmsPage', 'decodedContent', 'pageData'));
    }

    public function updateContact(Request $request, CmsPage $cmsPage)
    {
        try{

            $content = $cmsPage->content ? json_decode($cmsPage->content, true) : [];

            $content = array_merge($content, [
                'banner_heading' => $request->input('banner_heading'),
            ]);

            $cmsPage->update([
                'content' => json_encode($content),
            ]);

            if ($request->hasFile('banner_image')) {
                $cmsPage->clearMediaCollection('banner_image');
                $cmsPage->addMedia($request->file('banner_image'))->toMediaCollection('banner_image');
            }

            return redirect()->back()->with('success', 'CMS Page updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function editWebsiteSettings()
    {
        $pageData = (object)[
            'pageTabTitle' => 'Web Settings',
            'pageName' => 'Web Settings',
            'showTableInfo' => false,
        ];

        $cmsPage = \App\Models\CmsPage::where('slug', 'website-settings')->firstOrFail();
        $decodedContent = json_decode($cmsPage->content ?? '{}', true);

        return view('admin.cms.website-settings', compact('cmsPage', 'decodedContent', 'pageData'));
    }

    public function updateWebsiteSettings(Request $request, CmsPage $cmsPage)
    {
        try{
            
            $content = $cmsPage->content ? json_decode($cmsPage->content, true) : [];

            $content = array_merge($content, [
                'address' => $request->input('address'),
                'phone_number' => $request->input('phone_number'),
                'email' => $request->input('email'),
                'facebook_url' => $request->input('facebook_url'),
                'instagram_url' => $request->input('instagram_url'),
                'copyright_text' => $request->input('copyright_text'),
            ]);

            $cmsPage->update([
                'content' => json_encode($content),
            ]);

            if ($request->hasFile('logo')) {
                $cmsPage->clearMediaCollection('logo');
                $cmsPage->addMedia($request->file('logo'))->toMediaCollection('logo');
            }

            return redirect()->back()->with('success', 'Website settings updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
