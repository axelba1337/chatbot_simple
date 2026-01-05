<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Gemini Chatbot</title>
    <!-- Load Assets via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">

    <div class="w-full max-w-md bg-white rounded-lg shadow-lg overflow-hidden flex flex-col h-[80vh]">
        
        <!-- Header -->
        <div class="bg-blue-600 p-4 text-white font-bold text-center">
            Asisten AI (Gemini)
        </div>

        <!-- Chat Area (Tempat pesan muncul) -->
        <div id="chat-box" class="flex-1 p-4 overflow-y-auto space-y-4 bg-gray-50">
            <!-- Pesan Welcome -->
            <div class="flex justify-start">
                <div class="bg-gray-200 text-gray-800 p-3 rounded-lg max-w-[80%] text-sm">
                    Halo! Ada yang bisa saya bantu?
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="p-4 border-t bg-white flex gap-2">
            <input type="text" id="user-input" 
                class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500"
                placeholder="Ketik pesan..." onkeypress="handleEnter(event)">
            
            <button onclick="sendMessage()" id="send-btn"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                Kirim
            </button>
        </div>
        
        <!-- Menyimpan Session Token dari PHP ke Hidden Input -->
        <input type="hidden" id="session-token" value="{{ $sessionId }}">
    </div>

</body>
</html>