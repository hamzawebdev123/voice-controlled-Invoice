@extends('layout.app')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">🎙️ Voice Assistant Web App</h1>
        <p class="lead text-muted">Control your web experience using just your voice.</p>
    </div>

    <!-- About / Features -->
    <div class="row text-center mb-5">
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5>🗣️ Voice Commands</h5>
                <p>Fill forms, submit invoices, and navigate the app — all with your voice.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5>🧾 Smart Invoicing</h5>
                <p>Create and manage invoices easily, including PDF generation and history.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5>🌐 Accessible Design</h5>
                <p>Designed for hands-free use — perfect for accessibility and productivity.</p>
            </div>
        </div>
    </div>

    <!-- Try It Now -->
    <div class="text-center my-5">
        <h2 class="fw-semibold">🚀 Try It Now</h2>
        <p>Say commands like <strong>"go to register"</strong> or <strong>"my email is..."</strong> to see it in action.</p>
        <a href="{{ route('register') }}" class="btn btn-success btn-lg mt-3">Start Registering</a>
    </div>

    <!-- Voice Output -->
    <div class="alert alert-info text-center fw-bold" id="spoken-command">
        <!-- Will be filled by voice script -->
    </div>

    <!-- How It Works -->
    <div class="mt-5">
        <h3>📢 How It Works</h3>
        <ul class="list-group list-group-flush">
            <li class="list-group-item">🎤 Say commands like "home", "login", "dashboard".</li>
            <li class="list-group-item">🧠 Fill inputs using voice: "my name is John", "amount is 100".</li>
            <li class="list-group-item">✅ Submit forms using "submit invoice" or "login now".</li>
        </ul>
    </div>

    <!-- Footer -->
    <footer class="mt-5 pt-5 border-top text-center text-muted">
        <p>&copy; {{ date('Y') }} VoiceApp by Hamza Nadeem</p>
        <p>
            <a href="https://github.com/Hamza77Nadeem" class="text-decoration-none me-2">GitHub</a> |
            <a href="https://linkedin.com" class="text-decoration-none ms-2">LinkedIn</a>
        </p>
    </footer>
</div>
@endsection

@section('voice-script')
<script>
    let recognition;
    let isListening = false;

    function speak(text) {
        const msg = new SpeechSynthesisUtterance(text);
        msg.lang = 'en-US';
        window.speechSynthesis.cancel();
        window.speechSynthesis.speak(msg);
    }

    function normalizeCommand(cmd) {
        return cmd.replace(/\s+/g, " ").toLowerCase().trim();
    }

    function initVoiceAssistant() {
        recognition = new(window.SpeechRecognition || window.webkitSpeechRecognition)();
        recognition.continuous = true;
        recognition.lang = 'en-US';
        recognition.interimResults = false;

        recognition.onresult = function (event) {
            const command = normalizeCommand(event.results[event.results.length - 1][0].transcript);
            document.getElementById('spoken-command').innerText = `You said: "${command}"`;
            console.log("Voice Command:", command);

            if (command.includes("home")) {
                speak("Opening home page.");
                window.location.href = "{{ route('home') }}";
            } else if (command.includes("dashboard")) {
                speak("Opening dashboard.");
                window.location.href = "{{ route('dashboard') }}";
            } else if (command.includes("login")) {
                speak("Opening login page.");
                window.location.href = "{{ route('login') }}";
            } else if (command.includes("register")) {
                speak("Opening register page.");
                window.location.href = "{{ route('register') }}";
            }
        };

        recognition.onerror = e => console.error("Recognition error:", e.error);
        recognition.onend = () => isListening && recognition.start();
        recognition.start();
        isListening = true;
    }

    window.onload = initVoiceAssistant;
</script>
@endsection
