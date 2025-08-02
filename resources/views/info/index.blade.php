@extends('layout.dashboard')

@section('content')
<h1>🧾 Invoice Form</h1>
<p id="spoken-command" style="font-weight: bold; color: green;"></p>

<form id="invoice-form" method="POST" action="{{ route('info.store') }}">
    @csrf
    <div class="form-group mt-3">
        <label>Customer Name:</label>
        <input type="text" id="name" name="name" class="form-control" required>
    </div>
    <div class="form-group mt-3">
        <label>Item:</label>
        <input type="text" id="item" name="item" class="form-control" required>
    </div>
    <div class="form-group mt-3">
        <label>Amount:</label>
        <input type="number" id="amount" name="amount" class="form-control" required>
    </div>
    <button type="submit" id="submit-btn" class="btn btn-primary mt-3">Submit Invoice</button>
</form>
@if(session('success'))
    <div class="alert alert-success mt-3">
        {{ session('success') }}
    </div>
@endif
<a href="{{ route('info.pdf') }}" id="pdf-btn" class="btn btn-danger mt-3" target="_blank">
    📄 Generate PDF
</a>



@if($invoices->count())
    <h2 class="mt-5">📋 Your Submitted Invoices</h2>
    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Customer Name</th>
                <th>Item</th>
                <th>Amount</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoices as $invoice)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $invoice->name }}</td>
                    <td>{{ $invoice->item }}</td>
                    <td>${{ number_format($invoice->amount, 2) }}</td>
                    <td>{{ $invoice->created_at->format('Y-m-d h:i A') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p class="mt-4 text-muted">No invoices submitted yet.</p>
@endif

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
                speak("Going to home.");
                window.location.href = "{{ route('home') }}";
            }
           else if (command.includes("logout")) {
                speak("Going to home.");
                window.location.href = "{{ route('logout') }}";
            }

            // Fill form fields
            else if (command.includes("my name is")) {
                const raw = command.split("my name is")[1]?.trim();
                const name = raw.replace(/\s+/g, " ");
                const input = document.getElementById("name");
                if (input) {
                    input.value = name;
                    speak("Name filled.");
                }
            }
            else if (command.includes("item is")) {
                const item = command.split("item is")[1]?.trim();
                const input = document.getElementById("item");
                if (item && input) {
                    input.value = item;
                    speak("Item filled.");
                }
            }
            else if (command.includes("amount is")) {
                const amount = command.split("amount is")[1]?.trim().replace(/[^\d]/g, "");
                const input = document.getElementById("amount");
                if (amount && input) {
                    input.value = amount;
                    speak("Amount filled.");
                }
            }
            else if (command.includes("generate pdf") || command.includes("download pdf")) {
    speak("Generating PDF.");

    // Delay to allow speech synthesis to finish before triggering PDF
    setTimeout(() => {
        const pdfLink = document.getElementById("pdf-btn");
        if (pdfLink) {
            const a = document.createElement("a");
            a.href = pdfLink.href;
            a.target = "_blank";
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        } else {
            speak("PDF link not found.");
        }
    }, 1000); // Delay 1 second to avoid browser blocking
}






            // Submit
            else if (command.includes("submit invoice")) {
                const name = document.getElementById("name").value.trim();
                const item = document.getElementById("item").value.trim();
                const amount = document.getElementById("amount").value.trim();

                if (!name || !item || !amount) {
                    speak("Please fill out all fields before submitting.");
                    return;
                }

                speak("Submitting invoice.");
                document.getElementById("submit-btn").click();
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
