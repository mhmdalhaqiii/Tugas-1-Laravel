<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    private $genres = [
    ['id' => 1, 'name' => 'Inspiratif', 'description' => 'Berisi kisah-kisah yang membangkitkan semangat, motivasi, dan memberikan pelajaran hidup.'],
    ['id' => 2, 'name' => 'Komedi', 'description' => 'Genre yang bertujuan untuk menghibur dan memancing tawa pembaca melalui cerita lucu atau satir.'],
    ['id' => 3, 'name' => 'Sastra', 'description' => 'Karya tulis yang memiliki nilai seni, keindahan bahasa, dan kedalaman makna.'],
    ['id' => 4, 'name' => 'Roman', 'description' => 'Kisah yang berfokus pada hubungan percintaan dan emosi para tokohnya.'],
    ['id' => 5, 'name' => 'Biografi', 'description' => 'Tulisan yang menceritakan riwayat hidup seseorang berdasarkan fakta dan data otentik.'],
    ['id' => 6, 'name' => 'Fantasi', 'description' => 'Genre yang melibatkan sihir, dunia mitos, dan unsur-unsur supranatural.'],
    ['id' => 7, 'name' => 'Misteri', 'description' => 'Cerita yang penuh dengan teka-teki, ketegangan, dan investigasi untuk memecahkan suatu kasus.'],
    ['id' => 8, 'name' => 'Sains Fiksi', 'description' => 'Fiksi spekulatif yang berpusat pada konsep ilmiah, teknologi canggih, dan kehidupan di luar bumi.']
];

    public function getGenres(){
        return $this->genres;
    }
}
