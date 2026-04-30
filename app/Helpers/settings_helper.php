<?php

if (! function_exists('get_setting')) {
    /**
     * Get setting value by key.
     *
     * @param string $key
     * @param mixed  $default
     * @return mixed
     */
    function get_setting(string $key, $default = null)
    {
        static $settings_cache = [];
        
        if (isset($settings_cache[$key])) {
            return $settings_cache[$key];
        }

        $model = new \App\Models\SettingModel();
        $setting = $model->where('key', $key)->first();
        
        if (! $setting) {
            return $settings_cache[$key] = $default;
        }

        $val = $setting['value'];

        // Handle image path
        if ($setting['type'] === 'image' && !empty($val)) {
            // Check if it's a default asset or uploaded
            if (file_exists(FCPATH . 'uploads/settings/' . $val)) {
                $val = base_url('uploads/settings/' . $val);
            } else {
                $val = base_url('assets/' . $val);
            }
        }

        return $settings_cache[$key] = $val;
    }
}

if (! function_exists('wa_link')) {
    /**
     * Generate WhatsApp link with pre-filled message.
     */
    function wa_link(string $message = '')
    {
        $phone = get_setting('contact_whatsapp');
        if (empty($phone)) {
            return '#'; // Fallback if no phone set
        }
        
        // Clean phone number (remove +, spaces, etc)
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        if (empty($message)) {
            $message = "Hai Dinamika Visitama Indonesia, saya tertarik dengan layanan Anda, saya ingin mengetahui lebih lengkap terkait layanan ...";
        }
        
        return "https://wa.me/{$phone}?text=" . urlencode($message);
    }
}
