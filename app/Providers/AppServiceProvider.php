<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Ensure BaconQrCode, DASPRiD Enum & SimpleSoftwareIO are autoloaded cleanly
        spl_autoload_register(function ($class) {
            $base = base_path('vendor');
            if (str_starts_with($class, 'BaconQrCode\\')) {
                $file = $base . '/bacon/bacon-qr-code/src/' . str_replace('\\', '/', substr($class, 12)) . '.php';
                if (file_exists($file)) require_once $file;
            }
            if (str_starts_with($class, 'DASPRiD\\Enum\\')) {
                $file = $base . '/dasprid/enum/src/' . str_replace('\\', '/', substr($class, 13)) . '.php';
                if (file_exists($file)) require_once $file;
            }
            if (str_starts_with($class, 'SimpleSoftwareIO\\QrCode\\')) {
                $file = $base . '/simplesoftwareio/simple-qrcode/src/' . str_replace('\\', '/', substr($class, 24)) . '.php';
                if (file_exists($file)) require_once $file;
            }
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {
            static $cachedSettings = null;

            if ($cachedSettings === null) {
                try {
                    $dbSettings = Schema::hasTable('settings') ? Setting::getAllKeyValues() : [];
                } catch (\Throwable $e) {
                    $dbSettings = [];
                }

                $defaults = [
                    'institute_name'      => 'SKILL BHARAT COMPUTER INSTITUTE',
                    'site_name'           => 'SKILL BHARAT COMPUTER INSTITUTE',
                    'brand_short_name'    => 'SKILL BHARAT',
                    'parent_foundation'   => 'SKILL BHARAT COMPUTER INSTITUTE',
                    'corporate_cin'       => 'U85499BR2026OPC090202',
                    'institute_tagline'   => 'Learn • Practice • Grow',
                    'site_tagline'        => 'Learn • Practice • Grow',
                    'contact_phone'       => '9162384660',
                    'helpline_phone'      => '9162384660',
                    'whatsapp_number'     => '9162384660',
                    'corporate_address'   => 'Sasbahana, Sheikhpura, Bihar - 801105',
                    'corporate_office'    => 'Sasbahana, Sheikhpura, Bihar - 801105',
                    'contact_email'       => 'info@skillbharatcomputer.com',
                    'official_email'      => 'info@skillbharatcomputer.com',
                    'website'             => 'https://skillbharatcomputer.com',
                    'site_domain'         => 'skillbharatcomputer.com',
                    'institute_logo'      => 'images/skill-bharat-logo.png',
                    'institute_seal'      => null,
                    'director_signature'  => null,
                    'director_name'       => '',
                    'primary_color'       => '#001f6b',
                    'secondary_color'     => '#0047ab',
                    'accent_color'        => '#d98a00',
                    'inner_banner_image'  => 'images/banners/banner3.jpg',
                    'default_product_image' => 'images/default-product.jpg',
                    'default_mocktest_image' => 'images/default-mocktest.jpg',
                    'social_facebook'     => '',
                    'social_instagram'    => '',
                    'social_youtube'      => '',
                    'social_telegram'     => '',
                    'social_linkedin'     => '',
                    'footer_copyright'    => '© ' . date('Y') . ' SKILL BHARAT COMPUTER INSTITUTE. All Rights Reserved.',
                    'receipt_prefix'      => 'SBCI-RCP',
                    'certificate_prefix'  => 'SBCI/CERT',
                    'marksheet_prefix'    => 'SBCI/MS',
                    'currency_symbol'     => '₹',
                    'affiliation_text'    => 'Premier Institute of Computer Technology & Skill Development',
                    'academic_session'    => '2026-2027',
                    'admin_upi_id'        => '9162384660@upi',
                    'admin_upi_name'      => 'SKILL BHARAT COMPUTER INSTITUTE',
                    'admin_qr_code'       => null,
                    'admin_bank_name'     => 'State Bank of India',
                    'admin_bank_account_no'=> '38491028472',
                    'admin_bank_ifsc'     => 'SBIN0001234',
                    'admin_bank_holder'   => 'SKILL BHARAT COMPUTER INSTITUTE',
                ];

                $merged = array_merge($defaults, $dbSettings);

                // Normalize domain without protocol/trailing slash for clean display
                if (empty($merged['site_domain']) && !empty($merged['website'])) {
                    $parsedHost = parse_url($merged['website'], PHP_URL_HOST);
                    $merged['site_domain'] = $parsedHost ?: preg_replace('#^https?://|/.*$#i', '', $merged['website']);
                }
                if (empty($merged['brand_short_name'])) {
                    $merged['brand_short_name'] = $merged['institute_name'];
                }

                // Helper to resolve public/ or storage/ paths cleanly
                $resolveAssetUrl = function (?string $path, ?string $fallback = null): ?string {
                    if (!empty($path)) {
                        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                            return $path;
                        }
                        if (file_exists(public_path($path))) {
                            return asset($path) . '?v=' . @filemtime(public_path($path));
                        }
                        if (file_exists(public_path('storage/' . ltrim($path, '/')))) {
                            return asset('storage/' . ltrim($path, '/'));
                        }
                        if (file_exists(storage_path('app/public/' . ltrim($path, '/')))) {
                            return asset('storage/' . ltrim($path, '/'));
                        }
                    }
                    return $fallback;
                };

                $merged['logo_url'] = $resolveAssetUrl(
                    $merged['institute_logo'] ?? null,
                    asset('images/skill-bharat-logo.png')
                );
                $merged['seal_url'] = $resolveAssetUrl($merged['institute_seal'] ?? null, null);
                $merged['signature_url'] = $resolveAssetUrl($merged['director_signature'] ?? null, null);
                $merged['inner_banner_url'] = $resolveAssetUrl($merged['inner_banner_image'] ?? null, asset('images/banners/banner3.jpg'));
                $merged['default_product_url'] = $resolveAssetUrl($merged['default_product_image'] ?? null, asset('images/default-product.jpg'));
                $merged['default_mocktest_url'] = $resolveAssetUrl($merged['default_mocktest_image'] ?? null, asset('images/default-mocktest.jpg'));

                // Ignore broken legacy placeholder upload
                $favPath = $merged['institute_favicon'] ?? null;
                $legacyRoosterFavicon = 'uploads/settings/uW5GwbbJ4CkZpFnMk5VbWW9dv7urkajE9Un9VRhI.png';
                if (!empty($favPath) && $favPath !== $legacyRoosterFavicon) {
                    $merged['favicon_url'] = $resolveAssetUrl($favPath, null);
                }

                if (empty($merged['favicon_url'])) {
                    if (file_exists(public_path('images/favicon-96x96.png'))) {
                        $merged['favicon_url'] = asset('images/favicon-96x96.png') . '?v=' . @filemtime(public_path('images/favicon-96x96.png'));
                    } else {
                        $merged['favicon_url'] = $merged['logo_url'];
                    }
                }

                $merged['favicon_ico_url'] = asset('favicon.ico') . (file_exists(public_path('favicon.ico')) ? '?v=' . @filemtime(public_path('favicon.ico')) : '');
                $merged['favicon_48_url'] = file_exists(public_path('images/favicon-48x48.png'))
                    ? asset('images/favicon-48x48.png') . '?v=' . @filemtime(public_path('images/favicon-48x48.png'))
                    : $merged['favicon_url'];
                $merged['favicon_96_url'] = $merged['favicon_url'];
                $merged['apple_touch_icon_url'] = file_exists(public_path('apple-touch-icon.png'))
                    ? asset('apple-touch-icon.png') . '?v=' . @filemtime(public_path('apple-touch-icon.png'))
                    : $merged['favicon_url'];

                $cachedSettings = $merged;
            }

            $view->with('instituteSettings', $cachedSettings);
        });
    }
}
