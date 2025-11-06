<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'site_name' => $this->getSettingValue('site_name'),
            'site_description' => $this->getSettingValue('site_description'),
            'site_logo' => $this->getSettingValue('site_logo'),
            'contact_email' => $this->getSettingValue('contact_email'),
            'social_links' => [
                'facebook' => $this->getSettingValue('facebook_url'),
                'twitter' => $this->getSettingValue('twitter_url'),
                'linkedin' => $this->getSettingValue('linkedin_url'),
                'instagram' => $this->getSettingValue('instagram_url'),
            ],
            'seo' => [
                'meta_title' => $this->getSettingValue('seo_meta_title'),
                'meta_description' => $this->getSettingValue('seo_meta_description'),
                'meta_keywords' => $this->getSettingValue('seo_meta_keywords'),
                'google_analytics_id' => $this->getSettingValue('google_analytics_id'),
            ],
        ];
    }

    protected function getSettingValue($key)
    {
        return $this->resource->where('key', $key)->first()?->value;
    }
}