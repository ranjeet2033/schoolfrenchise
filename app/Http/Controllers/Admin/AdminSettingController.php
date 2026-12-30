<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Setting;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class AdminSettingController extends Controller
{
    /**
     * Display the system settings & complete rebranding hub.
     */
    public function index()
    {
        $savedSettings = Setting::getAllKeyValues();

        $defaults = [
            // Branding & Institute Identity
            'institute_name'               => 'SKILL BHARAT COMPUTER INSTITUTE',
            'brand_short_name'             => 'SKILL BHARAT',
            'parent_foundation'            => 'SKILL BHARAT COMPUTER INSTITUTE',
            'corporate_cin'                => '',
            'director_name'                => '',
            'institute_tagline'            => 'Learn • Practice • Grow',
            'affiliation_text'             => 'Premier Institute of Computer Technology & Skill Development',
            'footer_copyright'             => '© ' . date('Y') . ' SKILL BHARAT COMPUTER INSTITUTE. All Rights Reserved.',
            'institute_logo'               => 'images/skill-bharat-logo.png',
            'institute_favicon'            => 'images/favicon-96x96.png',
            'institute_seal'               => null,
            'director_signature'           => null,

            // Domain & Theme Colors
            'website'                      => 'https://skillbharatcomputer.com',
            'site_domain'                  => 'skillbharatcomputer.com',
            'primary_color'                => '#001f6b',
            'secondary_color'              => '#0047ab',
            'accent_color'                 => '#d98a00',
            'inner_banner_image'           => 'images/banners/banner3.jpg',
            'default_product_image'        => 'images/default-product.jpg',
            'default_mocktest_image'       => 'images/default-mocktest.jpg',

            // Communication & Corporate Location
            'contact_email'                => 'info@skillbharatcomputer.com',
            'contact_phone'                => '9162384660',
            'helpline_number'              => '9162384660',
            'whatsapp_number'              => '9162384660',
            'corporate_address'            => 'Sasbahana, Sheikhpura, Bihar - 801105',
            'site_office_hours'            => 'Mon - Sat: 9:00 AM - 6:00 PM',

            // Social Links
            'social_facebook'              => '',
            'social_instagram'             => '',
            'social_youtube'               => '',
            'social_telegram'              => '',
            'social_linkedin'              => '',

            // Academic & Operations
            'academic_session'             => '2026-2027',
            'admissions_open'              => '1',
            'exam_registrations_open'      => '1',
            'franchise_applications_open'  => '1',

            // Financial & Document Numbering
            'receipt_prefix'               => 'SBCI-RCP',
            'certificate_prefix'           => 'SBCI/CERT',
            'marksheet_prefix'             => 'SBCI/MS',
            'currency_symbol'              => '₹',
            'tax_percentage'               => '0.00',
            'franchise_admission_commission' => '200.00',

            // Integrations & Notification Toggles
            'online_payments_enabled'      => '1',
            'payment_gateway_mode'         => 'sandbox',
            'sms_alerts_enabled'           => '0',
            'whatsapp_alerts_enabled'      => '0',

            // Razorpay Gateway Parameters
            'razorpay_key_id'                  => '',
            'razorpay_key_secret'              => '',
            'razorpay_webhook_secret'          => '',
            'razorpay_wallet_recharge_enabled' => '1',

            // Head Office UPI & Franchise Wallet QR Settings
            'admin_upi_id'                 => '9162384660@upi',
            'admin_upi_name'               => 'SKILL BHARAT COMPUTER INSTITUTE',
            'admin_qr_code'                => null,
            'admin_bank_name'              => 'State Bank of India',
            'admin_bank_account_no'        => '38491028472',
            'admin_bank_ifsc'              => 'SBIN0001234',
            'admin_bank_holder'            => 'SKILL BHARAT COMPUTER INSTITUTE',
        ];

        $settings = array_merge($defaults, $savedSettings);

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update complete project branding & system configuration parameters.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            // Branding & Rebranding
            'institute_name'              => ['required', 'string', 'max:191'],
            'brand_short_name'            => ['nullable', 'string', 'max:100'],
            'parent_foundation'           => ['nullable', 'string', 'max:191'],
            'corporate_cin'               => ['nullable', 'string', 'max:100'],
            'director_name'               => ['nullable', 'string', 'max:150'],
            'institute_tagline'           => ['nullable', 'string', 'max:255'],
            'affiliation_text'            => ['nullable', 'string', 'max:500'],
            'footer_copyright'            => ['nullable', 'string', 'max:255'],
            'institute_logo'              => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:2048'],
            'institute_favicon'           => ['nullable', 'image', 'mimes:jpeg,png,webp,gif,ico', 'max:1024'],
            'institute_seal'              => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:2048'],
            'director_signature'          => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:2048'],
            'inner_banner_image'          => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:4096'],
            'default_product_image'       => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
            'default_mocktest_image'      => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],

            // Domain & Theme
            'website'                     => ['nullable', 'string', 'max:255'],
            'site_domain'                 => ['nullable', 'string', 'max:191'],
            'primary_color'               => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_color'             => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_color'                => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],

            // Contact
            'contact_email'               => ['required', 'email', 'max:191'],
            'contact_phone'               => ['required', 'string', 'max:50'],
            'helpline_number'             => ['nullable', 'string', 'max:50'],
            'whatsapp_number'             => ['nullable', 'string', 'max:50'],
            'corporate_address'           => ['required', 'string', 'max:500'],
            'site_office_hours'           => ['nullable', 'string', 'max:150'],

            // Social Links
            'social_facebook'             => ['nullable', 'string', 'max:255'],
            'social_instagram'            => ['nullable', 'string', 'max:255'],
            'social_youtube'              => ['nullable', 'string', 'max:255'],
            'social_telegram'             => ['nullable', 'string', 'max:255'],
            'social_linkedin'             => ['nullable', 'string', 'max:255'],

            // Academic
            'academic_session'            => ['required', 'string', 'max:50'],
            'admissions_open'             => ['nullable', 'boolean'],
            'exam_registrations_open'     => ['nullable', 'boolean'],
            'franchise_applications_open' => ['nullable', 'boolean'],

            // Financial
            'receipt_prefix'              => ['required', 'string', 'max:20'],
            'certificate_prefix'          => ['required', 'string', 'max:30'],
            'marksheet_prefix'            => ['required', 'string', 'max:30'],
            'currency_symbol'             => ['required', 'string', 'max:10'],
            'tax_percentage'              => ['nullable', 'numeric', 'min:0', 'max:100'],
            'franchise_admission_commission' => ['nullable', 'numeric', 'min:0'],

            // Integrations
            'online_payments_enabled'     => ['nullable', 'boolean'],
            'payment_gateway_mode'        => ['required', 'string', 'in:sandbox,live'],
            'sms_alerts_enabled'          => ['nullable', 'boolean'],
            'whatsapp_alerts_enabled'     => ['nullable', 'boolean'],

            // Razorpay Gateway Credentials
            'razorpay_key_id'                  => ['nullable', 'string', 'max:100'],
            'razorpay_key_secret'              => ['nullable', 'string', 'max:100'],
            'razorpay_webhook_secret'          => ['nullable', 'string', 'max:100'],
            'razorpay_wallet_recharge_enabled' => ['nullable', 'boolean'],

            // Head Office UPI & Bank Details
            'admin_upi_id'                => ['nullable', 'string', 'max:100'],
            'admin_upi_name'              => ['nullable', 'string', 'max:191'],
            'admin_qr_code'               => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:2048'],
            'admin_bank_name'             => ['nullable', 'string', 'max:100'],
            'admin_bank_account_no'       => ['nullable', 'string', 'max:50'],
            'admin_bank_ifsc'             => ['nullable', 'string', 'max:50'],
            'admin_bank_holder'           => ['nullable', 'string', 'max:191'],
        ]);

        return DB::transaction(function () use ($request, $validated) {
            // Group 1: Complete Branding & Identity (sync legacy alias keys too)
            $instituteName = trim($validated['institute_name']);
            $tagline = trim($validated['institute_tagline'] ?? '');
            $shortName = trim($validated['brand_short_name'] ?? '') ?: $instituteName;

            Setting::set('institute_name', $instituteName, 'branding');
            Setting::set('site_name', $instituteName, 'branding');
            Setting::set('brand_short_name', $shortName, 'branding');
            Setting::set('parent_foundation', trim($validated['parent_foundation'] ?? '') ?: $instituteName, 'branding');
            Setting::set('corporate_cin', trim($validated['corporate_cin'] ?? ''), 'branding');
            Setting::set('director_name', trim($validated['director_name'] ?? ''), 'branding');
            Setting::set('institute_tagline', $tagline, 'branding');
            Setting::set('site_tagline', $tagline, 'branding');
            Setting::set('affiliation_text', $validated['affiliation_text'] ?? '', 'branding');
            Setting::set('footer_copyright', trim($validated['footer_copyright'] ?? '') ?: ('© ' . date('Y') . ' ' . $instituteName . '. All Rights Reserved.'), 'branding');

            if ($request->hasFile('institute_logo')) {
                $logoPath = FileUploadService::uploadImage($request->file('institute_logo'), 'uploads/settings');
                Setting::set('institute_logo', $logoPath, 'branding');
            }

            if ($request->hasFile('institute_favicon')) {
                $favPath = FileUploadService::uploadImage($request->file('institute_favicon'), 'uploads/settings');
                Setting::set('institute_favicon', $favPath, 'branding');
            }

            if ($request->hasFile('institute_seal')) {
                $sealPath = FileUploadService::uploadImage($request->file('institute_seal'), 'uploads/settings');
                Setting::set('institute_seal', $sealPath, 'branding');
            }

            if ($request->hasFile('director_signature')) {
                $sigPath = FileUploadService::uploadImage($request->file('director_signature'), 'uploads/settings');
                Setting::set('director_signature', $sigPath, 'branding');
            }

            if ($request->hasFile('inner_banner_image')) {
                $ibPath = FileUploadService::uploadImage($request->file('inner_banner_image'), 'uploads/settings');
                Setting::set('inner_banner_image', $ibPath, 'branding');
            }

            if ($request->hasFile('default_product_image')) {
                $dpPath = FileUploadService::uploadImage($request->file('default_product_image'), 'uploads/settings');
                Setting::set('default_product_image', $dpPath, 'branding');
            }

            if ($request->hasFile('default_mocktest_image')) {
                $dmPath = FileUploadService::uploadImage($request->file('default_mocktest_image'), 'uploads/settings');
                Setting::set('default_mocktest_image', $dmPath, 'branding');
            }

            // Domain & Theme Colors
            $website = trim($validated['website'] ?? '');
            $domain = trim($validated['site_domain'] ?? '');
            if (empty($domain) && !empty($website)) {
                $domain = parse_url($website, PHP_URL_HOST) ?: preg_replace('#^https?://|/.*$#i', '', $website);
            }
            if (empty($website) && !empty($domain)) {
                $website = 'https://' . ltrim(preg_replace('#^https?://#i', '', $domain), '/');
            }
            Setting::set('website', $website, 'contact');
            Setting::set('site_domain', $domain, 'contact');
            Setting::set('primary_color', $validated['primary_color'] ?? '#001f6b', 'theme');
            Setting::set('secondary_color', $validated['secondary_color'] ?? '#0047ab', 'theme');
            Setting::set('accent_color', $validated['accent_color'] ?? '#d98a00', 'theme');

            // Group 2: Contact (sync legacy alias keys so CMS & public views update together)
            $email = trim($validated['contact_email']);
            $phone = trim($validated['contact_phone']);
            $helpline = trim($validated['helpline_number'] ?? '') ?: $phone;
            $whatsapp = trim($validated['whatsapp_number'] ?? '') ?: $phone;
            $address = trim($validated['corporate_address']);

            Setting::set('contact_email', $email, 'contact');
            Setting::set('official_email', $email, 'contact');
            Setting::set('site_email', $email, 'cms');
            Setting::set('contact_phone', $phone, 'contact');
            Setting::set('helpline_number', $helpline, 'contact');
            Setting::set('helpline_phone', $helpline, 'contact');
            Setting::set('site_helpline', $helpline, 'cms');
            Setting::set('whatsapp_number', $whatsapp, 'contact');
            Setting::set('site_whatsapp', $whatsapp, 'cms');
            Setting::set('corporate_address', $address, 'contact');
            Setting::set('corporate_office', $address, 'contact');
            Setting::set('site_address', $address, 'cms');
            if (isset($validated['site_office_hours'])) {
                Setting::set('site_office_hours', trim($validated['site_office_hours']), 'cms');
            }

            // Social Links
            Setting::set('social_facebook', trim($validated['social_facebook'] ?? ''), 'cms');
            Setting::set('social_instagram', trim($validated['social_instagram'] ?? ''), 'cms');
            Setting::set('social_youtube', trim($validated['social_youtube'] ?? ''), 'cms');
            Setting::set('social_telegram', trim($validated['social_telegram'] ?? ''), 'cms');
            Setting::set('social_linkedin', trim($validated['social_linkedin'] ?? ''), 'cms');

            // Group 3: Academic
            Setting::set('academic_session', $validated['academic_session'], 'academic');
            Setting::set('admissions_open', $request->boolean('admissions_open') ? '1' : '0', 'academic');
            Setting::set('exam_registrations_open', $request->boolean('exam_registrations_open') ? '1' : '0', 'academic');
            Setting::set('franchise_applications_open', $request->boolean('franchise_applications_open') ? '1' : '0', 'academic');

            // Group 4: Financial & Numbering
            Setting::set('receipt_prefix', strtoupper(trim($validated['receipt_prefix'])), 'financial');
            Setting::set('certificate_prefix', strtoupper(trim($validated['certificate_prefix'])), 'financial');
            Setting::set('marksheet_prefix', strtoupper(trim($validated['marksheet_prefix'])), 'financial');
            Setting::set('currency_symbol', $validated['currency_symbol'], 'financial');
            Setting::set('tax_percentage', (string) ($validated['tax_percentage'] ?? '0.00'), 'financial');
            Setting::set('franchise_admission_commission', (string) ($validated['franchise_admission_commission'] ?? '200.00'), 'financial');

            // Group 5: Integrations & Razorpay
            Setting::set('online_payments_enabled', $request->boolean('online_payments_enabled') ? '1' : '0', 'integrations');
            Setting::set('payment_gateway_mode', $validated['payment_gateway_mode'], 'integrations');
            Setting::set('sms_alerts_enabled', $request->boolean('sms_alerts_enabled') ? '1' : '0', 'integrations');
            Setting::set('whatsapp_alerts_enabled', $request->boolean('whatsapp_alerts_enabled') ? '1' : '0', 'integrations');
            Setting::set('razorpay_key_id', trim($validated['razorpay_key_id'] ?? ''), 'payment');
            Setting::set('razorpay_key_secret', trim($validated['razorpay_key_secret'] ?? ''), 'payment');
            Setting::set('razorpay_webhook_secret', trim($validated['razorpay_webhook_secret'] ?? ''), 'payment');
            Setting::set('razorpay_wallet_recharge_enabled', $request->boolean('razorpay_wallet_recharge_enabled') ? '1' : '0', 'payment');

            // Group 6: Head Office UPI & Wallet Recharge Settings
            if (isset($validated['admin_upi_id'])) {
                Setting::set('admin_upi_id', trim($validated['admin_upi_id']), 'payment');
            }
            if (isset($validated['admin_upi_name'])) {
                Setting::set('admin_upi_name', trim($validated['admin_upi_name']), 'payment');
            }
            if ($request->hasFile('admin_qr_code')) {
                $qrPath = FileUploadService::uploadImage($request->file('admin_qr_code'), 'uploads/settings');
                Setting::set('admin_qr_code', $qrPath, 'payment');
            }
            if (isset($validated['admin_bank_name'])) {
                Setting::set('admin_bank_name', trim($validated['admin_bank_name']), 'payment');
            }
            if (isset($validated['admin_bank_account_no'])) {
                Setting::set('admin_bank_account_no', trim($validated['admin_bank_account_no']), 'payment');
            }
            if (isset($validated['admin_bank_ifsc'])) {
                Setting::set('admin_bank_ifsc', strtoupper(trim($validated['admin_bank_ifsc'])), 'payment');
            }
            if (isset($validated['admin_bank_holder'])) {
                Setting::set('admin_bank_holder', trim($validated['admin_bank_holder']), 'payment');
            }

            AuditLog::record('settings_updated', null, null, [
                'updated_by' => auth()->id(),
                'ip'         => $request->ip(),
            ]);

            try {
                Artisan::call('view:clear');
            } catch (\Throwable $e) {
                // ignore non-critical view clear error
            }

            return redirect()->route('admin.settings.index')
                ->with('success', 'Complete project branding & system settings updated successfully! Changes are now live across the website, portals, and documents.');
        });
    }
}
