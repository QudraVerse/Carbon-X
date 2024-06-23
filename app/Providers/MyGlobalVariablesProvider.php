<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class MyGlobalVariablesProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
    
        $dataToShare = [
    'company_name' => 'Carbon - X',
    'company_description' => 'Carbon - X is a tool that allows us to build mass websites in seconds.',

    'page_title' => 'CARBON-X - Build Your Next Websites With Us',

    'contact_number_1' => '+212 XXX XX XX XX',
    'contact_number_2' => '+212 XXX XX XX XX',
    'contact_whatsapp_1' => '+212 XXX XX XX XX',
    'contact_whatsapp_2' => '+212 XXX XX XX XX',
    'contact_email_1' => 'info@carbon.ma',
    'contact_email_2' => 'info@carbon.ma',
    'physical_address' => '123 Hemmingway Street, Paris, France.',

    'social_facebook_link' => 'https://www.facebook.com/',
    'social_twitter_link' => 'https://www.twitter.com/',
    'social_instagram_link' => 'https://www.instagram.com/',
    'social_linkedin_link' => 'https://www.linkedin.com/company/',
    'social_youtube_link' => 'https://www.youtube.com/',
    'social_tiktok_link' => 'https://www.tiktok.com/',

];




    view()->share($dataToShare);
    }
}
