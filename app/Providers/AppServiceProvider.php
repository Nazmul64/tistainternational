<?php

namespace App\Providers;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            static $cachedSettings = null;

            if ($cachedSettings === null) {
                $defaults = [
                    'site_name' => 'TISTA INTERNATIONAL',
                    'site_tagline' => 'Food Production • Social Welfare • Travel & Tours',
                    'site_logo' => null,
                    'topbar_slogan' => 'সুস্থ জীবন, সমৃদ্ধ বাংলাদেশ | মানুষের পাশে, সমাজের জন্য • Together for a Better Tomorrow',
                    'topbar_email' => 'info@tistainternational.com.bd',
                    'topbar_website' => 'www.tistainternational.com',
                    'contact_phone' => '+880 1700-000000',
                    'contact_address' => 'ঢাকা, বাংলাদেশ',
                    'footer_about' => 'সুস্থ জীবন, সমৃদ্ধ বাংলাদেশ — মানুষের পাশে, সমাজের জন্য। খাদ্য নিরাপত্তা, সামাজিক কল্যাণ, শিক্ষা, চিকিৎসা এবং বৈদেশিক কর্মসংস্থানের মাধ্যমে একটি সমৃদ্ধ আগামী গড়তে আমরা প্রতিশ্রুতিবদ্ধ।',
                    'footer_tagline' => 'Together for a Better Tomorrow.',
                    'footer_copyright' => '© ' . date('Y') . ' TISTA INTERNATIONAL. সর্বস্বত্ব সংরক্ষিত।',
                    'developed_by_name' => 'Nazmul Hossain',
                    'developed_by_url' => 'https://facebook.com',
                    'social_facebook' => 'https://facebook.com',
                    'social_tiktok' => 'https://tiktok.com',
                    'social_whatsapp' => 'https://wa.me/8801700000000',
                    'social_linkedin' => 'https://linkedin.com',
                    'social_youtube' => '',
                ];

                try {
                    if (Schema::hasTable('system_settings')) {
                        $db = SystemSetting::pluck('setting_value', 'setting_key')->toArray();
                        $cachedSettings = array_merge($defaults, array_filter($db, fn ($v) => $v !== null && $v !== ''));
                    } else {
                        $cachedSettings = $defaults;
                    }
                } catch (\Throwable) {
                    $cachedSettings = $defaults;
                }
            }

            $view->with('siteSettings', $cachedSettings);
        });
    }
}
