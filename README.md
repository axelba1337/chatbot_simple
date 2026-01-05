# 🤖 Laravel Gemini Chatbot

Aplikasi Chatbot cerdas berbasis **Laravel 11** yang terintegrasi dengan **Google Gemini API**. Project ini mendukung percakapan yang memiliki "ingatan" (context-aware), proteksi keamanan input, dan antarmuka pengguna (UI) sederhana namun modern.

![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Gemini API](https://img.shields.io/badge/Google%20Gemini-AI-4285F4?style=for-the-badge&logo=google&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind-CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)

## 🌟 Fitur Utama

*   **Context Aware:** Chatbot mengingat percakapan sebelumnya (disimpan di database).
*   **Modular Architecture:** Menggunakan Service Pattern (`GeminiService`, `PromptBuilder`, `LLMInterface`).
*   **Security Guard:** Dilengkapi `ChatbotGuard` untuk mencegah *Prompt Injection* dan input berbahaya.
*   **Modern Stack:** Backend Laravel 11, Database MySQL, Frontend Blade + Tailwind CSS.
*   **Configurable:** Pengaturan Model, Temperature, dan Token mudah diubah via config.

## 📂 Struktur Project

```text
app/Services/
├── ChatbotGuard.php    # Validasi keamanan input
├── GeminiService.php   # Integrasi HTTP Client ke Google API
├── PromptBuilder.php   # Penyusun konteks chat & instruksi sistem
└── LLMInterface.php    # Interface untuk fleksibilitas AI