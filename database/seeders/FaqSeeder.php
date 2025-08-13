<?php

namespace Database\Seeders;

use App\Models\Faq;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Faq::insert([
            [
                'question' => '1. Who can use the platform?',
                'answer' => '<ul><li>Anyone of legal age (at least 18 years old) who wants to create creative content.&nbsp;</li><li>Minors from 16 years old may participate with parental or guardian consent.&nbsp;</li><li>Companies and brands seeking high-quality UGC can also register</li></ul>',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '2. Is support available if I encounter issues?',
                'answer' => '<p>Yes. Our support team is always available for questions or issues. You can reach us via email or through the contact form on the platform.</p>',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '3. How can I get more orders as a content creator?',
                'answer' => '<ul><li>Create a complete and appealing profile.</li><li>Upload high-quality photos and videos to showcase your work.</li><li>Meet deadlines and consistently deliver good results.</li><li>Set fair pricing – tips are available in your profile area.</li></ul>',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '4. How secure is my data?',
                'answer' => '<p>We protect your data using the highest security standards. Personal information is treated confidentially and used only within the platform. For more details, see our GDPR policies.</p>',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '5. What does it cost to use the platform?',
                'answer' => '<p>Registration on Skabe is free for both creators and companies. A 20% commission on the order value is charged only after successful completion of an order.</p>',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '6. How can I view my orders?',
                'answer' => '<p>All orders can be found under “My Orders” in your personal profile.</p>',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '7. Can I delete my account?',
                'answer' => '<p>Yes. Go to your account settings and select “Delete Account.” All data and open orders will be permanently removed.</p>',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '8. How do content creators get paid?',
                'answer' => '<p>Once your content is accepted by the company, the agreed payment is made via Stripe. Stripe supports secure payment methods such as PayPal or Klarna</p>',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '9. What types of content can be created?',
                'answer' => '<ul><li><strong>Paid Content:</strong> Videos for advertising campaigns that generate revenue for companies</li><li><strong>Organic Content:</strong> Videos aimed at organic reach, without direct monetization.</li><li><strong>Raw Footage:</strong> Unedited videos that companies can process further themselves.</li><li><strong>Photos:</strong> Images in various formats and styles.</li></ul>',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '10. What does “Buyout” mean when booking videos?',
                'answer' => '<ul><li><strong>Without Buyout:</strong> Usage period is 90 days.</li><li><strong>With Buyout: </strong>Unlimited usage rights for the entire protection period of the content</li></ul>',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
