<?php

namespace Database\Seeders;

use App\Models\DynamicPage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DynamicPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DynamicPage::insert([
            [
                "page_title"=> "Privacy And Policy",
                "page_slug"=> "privacy-and-policy",
                "page_content"=> "<p>Welcome to SKABE, a professional platform that connects UGC Creators with Brands and Companies for authentic content collaborations. These Terms and Conditions ('Terms') govern your use of our platform, including the website and mobile application (collectively, the 'Platform').<br>By using SKABE, you agree to comply with these Terms. If you do not agree, please do not use the Platform.</p><p>&nbsp;</p><h3>1. Eligibility</h3><ul><li>You must be at least 18 years old to use SKABE.</li><li>You must provide accurate and truthful information during registration.</li></ul><h3>2. Account Registration</h3><p>Users can sign up as:</p><ul><li>UGC Creators</li><li>Brands/Companies</li></ul><p>Secure login options include:</p><ul><li>Email &amp; password</li><li>Google/Apple login (OAuth)</li><li>OTP verification (email or mobile)</li></ul><h3>3. Platform Usage</h3><p>For UGC Creators:</p><ul><li>Create a detailed profile with a portfolio and service offerings</li><li>Communicate with potential clients</li><li>Complete and manage bookings</li><li>Receive and display reviews after job completion.</li></ul><p>For Clients (Brands/Companies):</p><ul><li>Search and filter creators by gender, country, language, and pricing</li><li>View full creator profiles</li><li>Book creators directly and chat through the platform</li></ul><h3>4. Payments</h3><ul><li>Payments are processed securely via integrated gateways (e.g., Stripe, Apple Pay, Google Pay).</li><li>SKABE may deduct a platform fee on successful transactions.</li><li>Refunds and payment disputes are handled case-by-case, with platform support.</li></ul><h3>5. Content Ownership</h3><ul><li>UGC Creators retain full rights to their content unless otherwise agreed.</li><li>Clients are granted usage rights only for content created under confirmed bookings.</li><li>SKABE may feature selected creator content (with permission) for marketing purposes.</li></ul><h3>6. Reviews and Ratings</h3><p>After a job is marked complete, clients can leave a 1–5 star review and comment. SKABE reserves the right to remove fake or harmful reviews.</p><h3>7. Prohibited Activities</h3><p>Users agree not to:</p><ul><li>Upload inappropriate or offensive content</li><li>Harass or abuse other users</li><li>Circumvent platform payments or rules</li><li>Impersonate others</li></ul><p>Violations may result in account suspension or termination.</p><h3>8. Termination &amp; Account Deletion</h3><p>SKABE reserves the right to suspend or terminate any account that violates our Terms. Users may request account deletion at any time.</p><h3>9. Limitation of Liability</h3><p>SKABE provides the platform but is not responsible for disputes between users. All engagements are at your own discretion and risk.</p><h3>10. Changes to Terms</h3><p>These Terms may be updated periodically. Continued use of SKABE signifies acceptance of any changes.</p><h3>11. Contact</h3><h3>&nbsp;</h3>",
            ]
        ]);
    }
}
