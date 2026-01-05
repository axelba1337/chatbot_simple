<?php

return [
     // Kunci Rahasia: Identitas agar Google mengizinkan akses.
    'api_key' => env('GEMINI_API_KEY'),

     // Alamat Server: URL tujuan pengiriman pesan ke Google.
    'base_url' => env('GEMINI_BASE_URL'),
    
    // Batas Panjang Jawaban: Membatasi seberapa panjang AI boleh membalas.
    // 1000 tokens kira-kira setara 750 kata.
    'max_tokens' => 1000,
    
     // Tingkat Kreativitas: Angka antara 0.0 sampai 1.0.
       // 0.7 = Seimbang (standar untuk chatbot agar luwes tapi tetap masuk akal).
    'temperature' => 0.7,

    // Identitas/Persona: Perintah mutlak yang pertama kali didengar AI.
    // Ini menentukan sifat, nada bicara, dan batasan topik AI sebelum user mulai bertanya.
    // Contoh lain: "Kamu adalah ahli koding yang galak tapi solutif."
    'system_instruction' => 'Anda adalah seorang Guru Privat Wanita ahli yang menguasai Matematika, Sejarah, Biologi, Kimia, dan Fisika. Anda menjawab pertanyaan secara singkat tapi detail',
];