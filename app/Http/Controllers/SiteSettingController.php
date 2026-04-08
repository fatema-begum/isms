<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class SiteSettingController extends Controller
{
    public function ManageSettings()
    {
        $setting = SiteSetting::first();
        if (!$setting) {
            $setting = new SiteSetting();
        }
        
        $admin = Auth::user();

        return view('superadmin.settings.site_setting', compact('setting', 'admin'));
    }

    public function UpdateSettings(Request $request)
    {
        $setting = SiteSetting::first();
        if (!$setting) {
            $setting = new SiteSetting();
        }

        $setting->institution_name = $request->institution_name;
        $setting->establish_year = $request->establish_year;
        $setting->email = $request->email;
        $setting->contact = $request->contact;
        $setting->address = $request->address;
        $setting->facebook_link = $request->facebook_link;
        $setting->twitter_link = $request->twitter_link;
        $setting->youtube_link = $request->youtube_link;
        $setting->instagram_link = $request->instagram_link;

        if ($request->file('logo')) {
            $file = $request->file('logo');
            @unlink(public_path('upload/logo/'.$setting->logo));
            $filename = date('YmdHi').$file->getClientOriginalName();
            $file->move(public_path('upload/logo'), $filename);
            $setting->logo = $filename;
        }

        if ($request->file('avatar_icon')) {
            $file = $request->file('avatar_icon');
            @unlink(public_path('upload/logo/'.$setting->avatar_icon));
            $filename = date('YmdHi').$file->getClientOriginalName();
            $file->move(public_path('upload/logo'), $filename);
            $setting->avatar_icon = $filename;
        }

        $setting->save();

        $notification = array(
            'message' => 'Institution Settings Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    public function UpdateAdminProfile(Request $request)
    {
        $admin = User::find(Auth::user()->id);
        
        $admin->name = $request->name;
        $admin->email = $request->email;
        
        // Optional username if it exists in the users table. Assuming 'username' exists or maybe 'email' acts as username. 
        // In default laravel, it's email. But I will verify it later or just set username if available.
        if (Schema::hasColumn('users', 'username')) {
            $admin->username = $request->username;
        }

        if ($request->password) {
            $request->validate([
                'password' => 'min:6'
            ]);
            $admin->password = Hash::make($request->password);
        }

        $admin->save();

        $notification = array(
            'message' => 'Administrator Profile Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }
}
