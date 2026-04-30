<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class Pengaturan extends BaseController
{
    public function index()
    {
        $model = new SettingModel();
        $settings = $model->findAll();
        
        $order = ['general', 'hero', 'about', 'contact', 'social'];
        $groups = [];
        foreach ($order as $o) { $groups[$o] = []; }
        foreach ($settings as $s) { $groups[$s['group']][] = $s; }
        $groups = array_filter($groups, function($items) { return !empty($items); });

        return view('admin/pengaturan/index', ['groups' => $groups]);
    }

    public function edit()
    {
        $model = new SettingModel();
        $settings = $model->findAll();
        
        $order = ['general', 'hero', 'about', 'contact', 'social'];
        $groups = [];
        foreach ($order as $o) { $groups[$o] = []; }
        foreach ($settings as $s) { $groups[$s['group']][] = $s; }
        $groups = array_filter($groups, function($items) { return !empty($items); });

        return view('admin/pengaturan/edit', ['groups' => $groups]);
    }

    public function update()
    {
        $model = new SettingModel();
        
        // Handle Text/Textarea Fields
        $posts = $this->request->getPost();
        foreach ($posts as $key => $value) {
            if ($key === 'csrf_test_name') continue;
            
            $setting = $model->where('key', $key)->first();
            if ($setting && $setting['type'] !== 'image') {
                // Sanitize contact_map to only allow iframes
                if ($key === 'contact_map' && !empty($value)) {
                    if (stripos($value, '<iframe') === false) {
                        $value = strip_tags($value); // Basic protection
                    }
                }
                $model->update($setting['id'], ['value' => $value]);
            }
        }

        // Handle File Uploads (Images)
        $files = $this->request->getFiles();
        if (!is_dir(FCPATH . 'uploads/settings')) {
            mkdir(FCPATH . 'uploads/settings', 0777, true);
        }

        foreach ($files as $key => $file) {
            if ($file->isValid() && !$file->hasMoved()) {
                $setting = $model->where('key', $key)->first();
                if ($setting && $setting['type'] === 'image') {
                    $newName = $file->getRandomName();
                    $file->move(FCPATH . 'uploads/settings', $newName);
                    
                    // Delete old file if exists
                    if (!empty($setting['value']) && file_exists(FCPATH . 'uploads/settings/' . $setting['value'])) {
                        @unlink(FCPATH . 'uploads/settings/' . $setting['value']);
                    }
                    
                    $model->update($setting['id'], ['value' => $newName]);
                }
            }
        }

        return redirect()->to('/admin/pengaturan')->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
