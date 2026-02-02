<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Display the settings page
     */
    public function index()
    {
        $logoPath = Setting::get('logo_path', 'images/WhatsApp Image 2026-01-05 at 2.18.52 PM.jpeg');
        $sidebarLogoPath = Setting::get('sidebar_logo_path', 'images/WhatsApp Image 2026-01-05 at 2.18.52 PM.jpeg');
        $companyName = Setting::get('company_name', 'Financial Ledger Report');
        $companyEmail = Setting::get('company_email', '');
        $companyPhone = Setting::get('company_phone', '');
        $companyAddress = Setting::get('company_address', '');
        
        return view('settings.index', compact('logoPath', 'sidebarLogoPath', 'companyName', 'companyEmail', 'companyPhone', 'companyAddress'));
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        $request->validate([
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'sidebar_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'company_name' => 'nullable|string|max:255',
            'company_email' => 'nullable|email|max:255',
            'company_phone' => 'nullable|string|max:50',
            'company_address' => 'nullable|string|max:500',
        ]);

        // Handle print logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists (only if it's in storage/logos)
            $oldLogo = Setting::get('logo_path');
            if ($oldLogo && str_starts_with($oldLogo, 'logos/')) {
                if (Storage::disk('public')->exists($oldLogo)) {
                    Storage::disk('public')->delete($oldLogo);
                }
            }

            // Upload new logo to storage/app/public/logos
            $logoPath = $request->file('logo')->store('logos', 'public');
            Setting::set('logo_path', $logoPath);
        }

        // Handle sidebar logo upload
        if ($request->hasFile('sidebar_logo')) {
            // Delete old sidebar logo if exists (only if it's in storage/logos)
            $oldSidebarLogo = Setting::get('sidebar_logo_path');
            if ($oldSidebarLogo && str_starts_with($oldSidebarLogo, 'logos/')) {
                if (Storage::disk('public')->exists($oldSidebarLogo)) {
                    Storage::disk('public')->delete($oldSidebarLogo);
                }
            }

            // Upload new sidebar logo to storage/app/public/logos
            $sidebarLogoPath = $request->file('sidebar_logo')->store('logos', 'public');
            Setting::set('sidebar_logo_path', $sidebarLogoPath);
        }

        // Update company information
        if ($request->filled('company_name')) {
            Setting::set('company_name', $request->company_name);
        }
        if ($request->filled('company_email')) {
            Setting::set('company_email', $request->company_email);
        }
        if ($request->filled('company_phone')) {
            Setting::set('company_phone', $request->company_phone);
        }
        if ($request->filled('company_address')) {
            Setting::set('company_address', $request->company_address);
        }

        return redirect()->route('settings.index')
            ->with('success', 'Settings updated successfully!');
    }
}
