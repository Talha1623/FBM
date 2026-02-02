@extends('layouts.sidebar')

@section('title', 'Settings')
@section('page-title', 'Settings')

@section('content')
<style>
    .settings-container {
        max-width: 800px;
    }

    .settings-card {
        background: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 20px;
    }

    .settings-card h3 {
        color: #333;
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #e5e7eb;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        color: #333;
        font-weight: 500;
        margin-bottom: 10px;
        font-size: 14px;
    }

    .logo-preview {
        margin-top: 15px;
        padding: 15px;
        background: #f9fafb;
        border-radius: 8px;
        border: 2px dashed #d1d5db;
        text-align: center;
    }

    .logo-preview img {
        max-width: 200px;
        max-height: 100px;
        object-fit: contain;
        border-radius: 4px;
    }

    .logo-preview p {
        color: #666;
        font-size: 13px;
        margin-top: 10px;
    }

    .file-input-wrapper {
        position: relative;
        display: inline-block;
        width: 100%;
    }

    .file-input-wrapper input[type="file"] {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
        outline: none;
        cursor: pointer;
    }

    .file-input-wrapper input[type="file"]:focus {
        border-color: #003471;
        box-shadow: 0 0 0 3px rgba(0, 52, 113, 0.1);
    }

    .btn-submit {
        background: #003471;
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-submit:hover {
        background: #004a9f;
        transform: translateY(-2px);
    }

    .form-group .error {
        color: #ef4444;
        font-size: 13px;
        margin-top: 5px;
    }

    .info-text {
        color: #666;
        font-size: 13px;
        margin-top: 8px;
        font-style: italic;
    }

    .form-group input[type="text"],
    .form-group input[type="email"],
    .form-group textarea {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
        outline: none;
        font-family: inherit;
    }

    .form-group input[type="text"]:focus,
    .form-group input[type="email"]:focus,
    .form-group textarea:focus {
        border-color: #003471;
        box-shadow: 0 0 0 3px rgba(0, 52, 113, 0.1);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }

    @media (max-width: 768px) {
        .settings-card > div[style*="grid-template-columns"] {
            grid-template-columns: 1fr !important;
            gap: 20px !important;
        }
    }
</style>

<div class="settings-container">
    <div style="display: flex; align-items: center; margin-bottom: 25px;">
        <h2 style="color: #333; font-size: 24px; margin: 0;">Settings</h2>
    </div>

    @if(session('success'))
        <div style="background: #d1fae5; color: #065f46; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #6ee7b7;">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #fee2e2; color: #991b1b; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fca5a5;">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
        @csrf
        <div class="settings-card">
            <h3>Logo Settings</h3>
            
            <!-- Logo Settings Row - 2 Columns -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 20px;">
                <!-- Print Logo Column -->
                <div>
                    <h4 style="color: #333; font-size: 16px; font-weight: 600; margin-bottom: 10px;">Print Logo</h4>
                    <p class="info-text" style="margin-bottom: 15px;">Upload a logo that will be used in all print views (Financial Ledger, Payment Receipts, etc.)</p>
                    
                    <div class="form-group">
                        <label for="logo">Print Logo</label>
                        <div class="file-input-wrapper">
                            <input type="file" id="logo" name="logo" accept="image/*" onchange="previewLogo(this, 'logoPreview', 'currentLogo')">
                        </div>
                        @error('logo')
                            <div class="error">{{ $message }}</div>
                        @enderror
                        <p class="info-text">Supported formats: JPEG, PNG, JPG, GIF (Max size: 2MB)</p>
                    </div>

                    <div class="logo-preview" id="logoPreview">
                        <p style="margin-bottom: 10px; font-weight: 600; color: #333;">Current Print Logo:</p>
                        @php
                            $logoUrl = str_starts_with($logoPath, 'storage/') ? asset('storage/' . str_replace('storage/', '', $logoPath)) : (str_starts_with($logoPath, 'logos/') ? asset('storage/' . $logoPath) : asset($logoPath));
                        @endphp
                        <img src="{{ $logoUrl }}" alt="Current Print Logo" id="currentLogo">
                        <p>This logo will appear in all print views</p>
                    </div>
                </div>

                <!-- Sidebar Logo Column -->
                <div>
                    <h4 style="color: #333; font-size: 16px; font-weight: 600; margin-bottom: 10px;">Sidebar Logo</h4>
                    <p class="info-text" style="margin-bottom: 15px;">Upload a logo that will be used in the sidebar navigation</p>
                    
                    <div class="form-group">
                        <label for="sidebar_logo">Sidebar Logo</label>
                        <div class="file-input-wrapper">
                            <input type="file" id="sidebar_logo" name="sidebar_logo" accept="image/*" onchange="previewLogo(this, 'sidebarLogoPreview', 'currentSidebarLogo')">
                        </div>
                        @error('sidebar_logo')
                            <div class="error">{{ $message }}</div>
                        @enderror
                        <p class="info-text">Supported formats: JPEG, PNG, JPG, GIF (Max size: 2MB)</p>
                    </div>

                    <div class="logo-preview" id="sidebarLogoPreview">
                        <p style="margin-bottom: 10px; font-weight: 600; color: #333;">Current Sidebar Logo:</p>
                        @php
                            $sidebarLogoUrl = str_starts_with($sidebarLogoPath, 'storage/') ? asset('storage/' . str_replace('storage/', '', $sidebarLogoPath)) : (str_starts_with($sidebarLogoPath, 'logos/') ? asset('storage/' . $sidebarLogoPath) : asset($sidebarLogoPath));
                        @endphp
                        <img src="{{ $sidebarLogoUrl }}" alt="Current Sidebar Logo" id="currentSidebarLogo">
                        <p>This logo will appear in the sidebar</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="settings-card">
            <h3>Company Information</h3>
            <p class="info-text">This information will appear in Financial Ledger print reports</p>
            
            <div class="form-group">
                <label for="company_name">Company Name <span style="color: #ef4444;">*</span></label>
                <input type="text" id="company_name" name="company_name" value="{{ old('company_name', $companyName) }}" required placeholder="Enter company name">
                @error('company_name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="company_email">Email</label>
                <input type="email" id="company_email" name="company_email" value="{{ old('company_email', $companyEmail) }}" placeholder="Enter company email">
                @error('company_email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="company_phone">Phone</label>
                <input type="text" id="company_phone" name="company_phone" value="{{ old('company_phone', $companyPhone) }}" placeholder="Enter company phone">
                @error('company_phone')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="company_address">Address</label>
                <textarea id="company_address" name="company_address" rows="3" placeholder="Enter company address">{{ old('company_address', $companyAddress) }}</textarea>
                @error('company_address')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 20px;">
            <button type="submit" class="btn-submit">Save Settings</button>
        </div>
    </form>
</div>

<script>
    function previewLogo(input, previewId, logoId) {
        const preview = document.getElementById(previewId);
        const currentLogo = document.getElementById(logoId);
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                currentLogo.src = e.target.result;
                const previewText = preview.querySelector('p');
                if (previewText) {
                    previewText.textContent = previewText.textContent.replace('Current', 'New');
                }
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
