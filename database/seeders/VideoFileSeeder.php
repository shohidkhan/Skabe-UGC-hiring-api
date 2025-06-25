<?php

namespace Database\Seeders;

use App\Models\VideoFile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VideoFileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        VideoFile::insert([
            [
                'title'=>'Both Final Ad and Raw Files',
                'description'=>'Receive the UGC ad for immediate use while retaining the raw video files for future flexibility.',
                'icon'=>'/backend/images/both.png'
            ],
            [
                'title'=>'Raw Video Files Only',
                'description'=>'Gain access to the raw video files, providing you with full creative control to repurpose the content.',
                'icon'=>'/backend/images/raw.png'
            ],
            [
                'title'=>'Final Ad Cut to Length',
                'description'=>'Get a ready-made UGC ad precisely tailored to your ordered video length.',
                'icon'=>'/backend/images/final.png'
            ],

        ]);
    }
}
