<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name_en' => 'Puja Preparation',
                'name_bn' => 'পূজা প্রস্তুতি',
                'slug' => 'puja-preparation',
                'description_en' => 'Assisting priests with puja items, ritual preparations, and altar setup.',
                'description_bn' => 'পুরোহিতকে সাহায্য, পূজার উপাচার সামগ্রী সংগ্রহ ও বেদি প্রস্তুত করা।',
                'is_active' => true,
                'display_order' => 1,
            ],
            [
                'name_en' => 'Decoration & Pandal',
                'name_bn' => 'সাজসজ্জা ও প্যান্ডেল',
                'slug' => 'decoration-pandal',
                'description_en' => 'Temple decoration, stage setup, backdrop design, and pandal supervision.',
                'description_bn' => 'মন্দির চত্বর সাজসজ্জা, মঞ্চ নির্মাণ ও প্যান্ডেল তত্ত্বাবধান।',
                'is_active' => true,
                'display_order' => 2,
            ],
            [
                'name_en' => 'Flower Arrangement',
                'name_bn' => 'পুষ্পমাল্য ও ফুল সাজানো',
                'slug' => 'flower-arrangement',
                'description_en' => 'Garland making, flower sorting, offering setup, and deity ornamentation.',
                'description_bn' => 'মালা গাঁথা, ফুল বাছাই ও দেব-দেবীর অঙ্গরাগে পুষ্পসজ্জা।',
                'is_active' => true,
                'display_order' => 3,
            ],
            [
                'name_en' => 'Lighting & Sound',
                'name_bn' => 'আলোকসজ্জা ও শব্দ ব্যবস্থা',
                'slug' => 'lighting-sound',
                'description_en' => 'Operating sound systems, microphones, lighting fixtures, and power backups.',
                'description_bn' => 'মাইক্রোফোন ও সাউন্ড সিস্টেম পরিচালনা এবং বিদ্যুৎ ও আলোকসজ্জা তত্ত্বাবধান।',
                'is_active' => true,
                'display_order' => 4,
            ],
            [
                'name_en' => 'Stage Management',
                'name_bn' => 'মঞ্চ ব্যবস্থাপনা',
                'slug' => 'stage-management',
                'description_en' => 'Coordinating cultural performances, guest speeches, and ceremony schedules.',
                'description_bn' => 'সাংস্কৃতিক অনুষ্ঠান, অতিথি বক্তব্য ও মঞ্চের শৃঙ্খলা পরিচালনা।',
                'is_active' => true,
                'display_order' => 5,
            ],
            [
                'name_en' => 'Crowd & Queue Management',
                'name_bn' => 'ভিড় ও শৃঙ্খলা নিয়ন্ত্রণ',
                'slug' => 'crowd-queue-management',
                'description_en' => 'Maintaining devotee queues, entry/exit gates, and smooth movement.',
                'description_bn' => 'ভক্তদের সুশৃঙ্খল লাইন, প্রবেশ ও প্রস্থান ফটক নিয়ন্ত্রণ।',
                'is_active' => true,
                'display_order' => 6,
            ],
            [
                'name_en' => 'Guest Assistance',
                'name_bn' => 'অতিথি সেবা ও সংবর্ধনা',
                'slug' => 'guest-assistance',
                'description_en' => 'Welcoming dignitaries, senior devotees, and facilitating seating arrangements.',
                'description_bn' => 'সম্মানিত অতিথি ও প্রবীণ ভক্তদের অভ্যর্থনা ও আসন ব্যবস্থা।',
                'is_active' => true,
                'display_order' => 7,
            ],
            [
                'name_en' => 'Prasad Distribution',
                'name_bn' => 'প্রসাদ তৈরি ও বিতরণ',
                'slug' => 'prasad-distribution',
                'description_en' => 'Packaging, managing distribution counters, and distributing consecrated offerings.',
                'description_bn' => 'মহাপ্রসাদ প্যাকেটকরণ এবং সুশৃঙ্খলভাবে ভক্তদের মাঝে বিতরণ।',
                'is_active' => true,
                'display_order' => 8,
            ],
            [
                'name_en' => 'Bhog Cooking & Kitchen Support',
                'name_bn' => 'ভোগ রান্না ও রান্নাঘর সহায়তা',
                'slug' => 'bhog-cooking-kitchen-support',
                'description_en' => 'Assisting kitchen priests, chopping vegetables, washing utensils, and dining setup.',
                'description_bn' => 'ভোগ রান্নায় সহায়তা, সবজি কাটা, বাসন পরিষ্কার ও পঙ্‌ক্তি ভোজন আয়োজন।',
                'is_active' => true,
                'display_order' => 9,
            ],
            [
                'name_en' => 'Cleaning & Maintenance',
                'name_bn' => 'পরিচ্ছন্নতা ও রক্ষণাবেক্ষণ',
                'slug' => 'cleaning-maintenance',
                'description_en' => 'Premises cleaning, waste disposal, washroom hygiene, and shoe-stall management.',
                'description_bn' => 'মন্দির অঙ্গন পরিষ্কার, আবর্জনা অপসারণ এবং জুতা কাউন্টার পরিচালনা।',
                'is_active' => true,
                'display_order' => 10,
            ],
            [
                'name_en' => 'Security & Safety Assistance',
                'name_bn' => 'নিরাপত্তা সহায়তা',
                'slug' => 'security-safety-assistance',
                'description_en' => 'Temple perimeter watch, emergency first-aid desk coordination, and fire safety.',
                'description_bn' => 'মন্দির চত্বরে নজরদারি, প্রাথমিক চিকিৎসা ও জরুরি অগ্নিনির্বাপণ সতর্কতা।',
                'is_active' => true,
                'display_order' => 11,
            ],
            [
                'name_en' => 'General Support',
                'name_bn' => 'সাধারণ সহায়তা',
                'slug' => 'general-support',
                'description_en' => 'General volunteering, errands, logistics, and multi-purpose support.',
                'description_bn' => 'বিবিধ প্রয়োজনে সার্বক্ষণিক স্বেচ্ছাসেবামূলক সেবা প্রদান।',
                'is_active' => true,
                'display_order' => 12,
            ],
        ];

        foreach ($categories as $category) {
            DB::table('service_categories')->updateOrInsert(
                ['slug' => $category['slug']],
                array_merge($category, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
