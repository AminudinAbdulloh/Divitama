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
