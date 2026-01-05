import './bootstrap';

// Fungsi agar bisa dipanggil dari HTML
window.handleEnter = (e) => {
    if (e.key === 'Enter') sendMessage();
};

window.sendMessage = async () => {
    const inputField = document.getElementById('user-input');
    const chatBox = document.getElementById('chat-box');
    const sendBtn = document.getElementById('send-btn');
    const sessionToken = document.getElementById('session-token').value;
    
    const message = inputField.value.trim();
    if (!message) return;

    // 1. Tampilkan Pesan User ke UI
    appendMessage(message, 'user');
    inputField.value = '';
    inputField.disabled = true;
    sendBtn.disabled = true;
    sendBtn.innerText = '...';

    try {
        // 2. Kirim ke API Laravel (Backend yang sudah kita buat)
        const response = await fetch('/api/v1/chatbot/send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                session_token: sessionToken,
                message: message
            })
        });

        const result = await response.json();

        if (result.status === 'success') {
            // 3. Tampilkan Balasan Bot
            appendMessage(result.data.reply, 'bot');
        } else {
            appendMessage('Error: ' + result.message, 'bot');
        }

    } catch (error) {
        appendMessage('Gagal terhubung ke server.', 'bot');
        console.error(error);
    } finally {
        inputField.disabled = false;
        sendBtn.disabled = false;
        sendBtn.innerText = 'Kirim';
        inputField.focus();
    }
};

function appendMessage(text, role) {
    const chatBox = document.getElementById('chat-box');
    const div = document.createElement('div');
    
    // Style User vs Bot (Tailwind)
    if (role === 'user') {
        div.className = "flex justify-end";
        div.innerHTML = `<div class="bg-blue-600 text-white p-3 rounded-lg max-w-[80%] text-sm">${text}</div>`;
    } else {
        div.className = "flex justify-start";
        div.innerHTML = `<div class="bg-gray-200 text-gray-800 p-3 rounded-lg max-w-[80%] text-sm">${text}</div>`;
    }

    chatBox.appendChild(div);
    chatBox.scrollTop = chatBox.scrollHeight; // Auto scroll ke bawah
}