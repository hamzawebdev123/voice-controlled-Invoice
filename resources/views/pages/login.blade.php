@extends('layout.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <!-- Login Card -->
            <div class="card shadow-lg border-0">
                <div class="card-body p-4">
                    <h2 class="card-title text-center mb-4">🔐 Login to Your Account</h2>
                    <p id="spoken-command" class="text-center fw-bold text-success mb-3"></p>

                    <!-- Login Form -->
                    <form id="login-form" method="POST" action="{{ route('login.user') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="e.g. user@example.com" required>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Your secure password" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary" id="login-button">Login</button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <a href="{{ route('register') }}" class="text-decoration-none">Don't have an account? Register</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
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

        recognition.onresult = function(event) {
            const command = normalizeCommand(event.results[event.results.length - 1][0].transcript);
            document.getElementById('spoken-command').innerText = `You said: "${command}"`;
            console.log("Voice Command:", command);

            // 🌐 Navigation
            if (command.includes("home")) {
                speak("Opening home page.");
                window.location.href = "{{ route('home') }}";
            } else if (command.includes("dashboard")) {
                speak("Opening dashboard.");
                window.location.href = "{{ route('dashboard') }}";
            } else if (command.includes("register") && command !== "login now") {
                speak("Opening register page.");
                window.location.href = "{{ route('register') }}";
            }

            // 🧠 Fill Form
            else if (command.includes("my email is")) {
                const raw = command.split("my email is")[1]?.trim();
                const email = raw.replace(/ at /g, "@").replace(/ dot /g, ".").replace(/\s/g, "");
                const input = document.getElementById("email");
                if (input) {
                    input.value = email;
                    speak("Email filled.");
                }
            } else if (command.includes("my password is")) {
                const pass = command.split("my password is")[1]?.trim();
                const input = document.getElementById("password");
                if (pass && input) {
                    input.value = pass;
                    speak("Password filled.");
                }
            }

            // ✅ Submit
            else if (command.includes("login now")) {
                const form = document.getElementById("login-form");
                const email = form.querySelector("#email").value.trim();
                const password = form.querySelector("#password").value.trim();

                if (!email || !password) {
                    speak("Please fill out both email and password.");
                    return;
                }

                speak("Logging you in.");
                if (typeof form.requestSubmit === "function") {
                    form.requestSubmit();
                } else {
                    const event = new Event("submit", { bubbles: true, cancelable: true });
                    form.dispatchEvent(event);
                }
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
