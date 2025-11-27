function sendMessage() {
    const userInput = document.getElementById("user-input").value.trim();
    if (!userInput) return;

    const chatBox = document.getElementById("chat-box");

    // Append user message
    appendMessage("You", userInput, "user-message");

    // Clear input field
    document.getElementById("user-input").value = "";

    // Show typing indicator
    const typingIndicator = document.createElement("div");
    typingIndicator.className = "message bot-message";
    typingIndicator.id = "typing-indicator";
    typingIndicator.textContent = "Bot is typing...";
    chatBox.appendChild(typingIndicator);
    chatBox.scrollTop = chatBox.scrollHeight;

    fetch("chatbot.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `message=${encodeURIComponent(userInput)}`
    })
    .then(response => response.json())
    .then(data => {
        // Remove typing indicator
        document.getElementById("typing-indicator").remove();

        // Append bot response
        appendMessage("Bot", data.reply, "bot-message");
    })
    .catch(error => {
        document.getElementById("typing-indicator").remove();
        appendMessage("Bot", "Error: Unable to fetch response.", "bot-message");
        console.error("Error:", error);
    });
}

// Function to append messages
function appendMessage(sender, message, className) {
    const chatBox = document.getElementById("chat-box");
    const msgDiv = document.createElement("div");
    msgDiv.className = `message ${className}`;
    msgDiv.innerHTML = `<strong>${sender}:</strong> ${message}`;
    chatBox.appendChild(msgDiv);
    chatBox.scrollTop = chatBox.scrollHeight; // Auto-scroll
}

// Handle Enter key press
function handleKeyPress(event) {
    if (event.key === "Enter") {
        sendMessage();
    }
}
