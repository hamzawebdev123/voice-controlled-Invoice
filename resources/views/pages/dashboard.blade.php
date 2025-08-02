@extends('layout.dashboard')

@section('content')
    <h1>📊 Dashboard Page</h1>
    <p>Welcome to the dashboard! Here you can view your basic information.</p>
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

            if (command.includes("info")) {
                speak("Opening info.");
                window.location.href = "{{ route('info.index') }}";
            } else if (command.includes("logout")) {
                speak("Logging out.");
                window.location.href = "{{ route('logout') }}";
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
