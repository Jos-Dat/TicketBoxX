<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingsAdminController extends Controller
{
    public function index()
    {
        // lấy từ config or DB
        return view ('admin.settings.index');
    }

    public function settings(Request $request){
        if ($request->isMethod('post')) {

            $data = $request->only([
                'site_name',
                'support_email',
                'default_event_status',
                'default_currency',
                'timezone',
                'maintenance_mode',
                'enable_email_notifications'
            ]);

            foreach ($data as $key => $value) {
                set_setting($key, $value);
            }

            return back()->with('success', 'Cài đặt đã được lưu thành công!');
        }

        $settings = [
            'site_name' => setting('site_name', 'TicketBox Manager'),
            'support_email' => setting('support_email', 'support@example.com'),
            'default_event_status' => setting('default_event_status', 'draft'),
            'default_currency' => setting('default_currency', 'VND'),
            'timezone' => setting('timezone', 'Asia/Ho_Chi_Minh'),
            'maintenance_mode' => setting('maintenance_mode', 'off'),
            'enable_email_notifications' => setting('enable_email_notifications', '1'),
        ];

        return view('admin.settings.index', compact('settings'));
    } 
    
    
    public function update(Request $request)
    {
        return back()-> with('success', 'Đã lưu cài đặt');
    }

    
}