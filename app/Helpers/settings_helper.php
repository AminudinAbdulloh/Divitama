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
        $model = new \App\Models\SettingModel();
        $val = $model->getVal($key);
        
        if ($val === null) {
            return $default;
        }

        // Handle image path
        $setting = $model->where('key', $key)->first();
        if ($setting && $setting['type'] === 'image' && !empty($val)) {
            // Check if it's a default asset or uploaded
            if (file_exists(FCPATH . 'uploads/settings/' . $val)) {
                return base_url('uploads/settings/' . $val);
            }
            return base_url('assets/' . $val);
        }

        return $val;
    }
}

if (! function_exists('wa_link')) {
    /**
     * Generate WhatsApp link with pre-filled message.
     */
    function wa_link(string $message = '')
    {
        $phone = get_setting('contact_whatsapp');
        // Clean phone number (remove +, spaces, etc)
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        if (empty($message)) {
            $message = "Hai Dinamika Visitama Indonesia, saya tertarik dengan layanan Anda, saya ingin mengetahui lebih lengkap terkait layanan ...";
        }
        
        return "https://wa.me/{$phone}?text=" . urlencode($message);
    }
}
