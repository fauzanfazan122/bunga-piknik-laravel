@extends($admin ? 'admin.layouts.app' : 'user.layouts.app')

@section('page_title', 'Tanya AI')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/chatbot.css') }}">
@endsection

@section('content')
    <section class="ai-page" aria-labelledby="ai-title">
        <div class="ai-shell">
            <header class="ai-heading">
                <span class="ai-eyebrow"><i class="bi bi-stars"></i> ASISTEN BUNGA PIKNIK</span>
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
                    <div>
                        <h1 id="ai-title">Ada yang ingin ditanyakan?</h1>
                        <p class="mb-0">
                            {{ $admin ? 'Tanya tentang produk, laporan toko, dan produk terlaris.' : 'Tanya tentang bunga, pilihan produk, stok, atau rekomendasi untuk momen spesial.' }}
                        </p>
                    </div>
                    @unless ($admin)
                        <a class="ai-whatsapp-link" href="https://wa.me/6285185240476" target="_blank"
                            rel="noopener noreferrer">
                            <i class="bi bi-whatsapp"></i><span>Hubungi penjual</span><i class="bi bi-arrow-up-right"></i>
                        </a>
                    @endunless
                </div>
            </header>

            <div class="ai-chat-card">
                <div class="ai-chat-topbar">
                    <div class="d-flex align-items-center gap-3">
                        <div class="ai-avatar"><i class="bi bi-flower2"></i></div>
                        <div>
                            <div class="fw-semibold">Asisten Bunga Piknik</div>
                            <div class="ai-online"><span></span> Siap membantu seputar toko</div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary ai-clear-button" data-bs-toggle="modal"
                        data-bs-target="#konfirmasiHapusChat">
                        <i class="bi bi-arrow-counterclockwise me-1"></i><span>Percakapan baru</span>
                    </button>
                </div>

                <div class="ai-messages" id="aiMessages" aria-live="polite" aria-relevant="additions text">
                    <div class="ai-message-row ai-message-assistant">
                        <div class="ai-message-avatar"><i class="bi bi-stars"></i></div>
                        <div class="ai-message-content">
                            <div class="ai-message-bubble">Halo! Saya bisa bantu mencari bunga yang tersedia atau memberi
                                rekomendasi sesuai kebutuhanmu.</div>
                            <span class="ai-message-time">Asisten</span>
                        </div>
                    </div>
                </div>

                <div class="ai-suggestions" id="aiSuggestions" aria-label="Contoh pertanyaan">
                    @if ($admin)
                        <button type="button" class="ai-suggestion">Bagaimana laporan bulan ini?</button>
                        <button type="button" class="ai-suggestion">Apa produk terlaris bulan ini?</button>
                        <button type="button" class="ai-suggestion">Bandingkan pendapatan dengan bulan lalu</button>
                    @else
                        <button type="button" class="ai-suggestion">Bunga apa yang tersedia?</button>
                        <button type="button" class="ai-suggestion">Rekomendasi untuk hadiah ulang tahun</button>
                        <button type="button" class="ai-suggestion">Produk apa yang bisa disewa?</button>
                    @endif
                </div>

                <form class="ai-composer" id="aiForm" data-endpoint="{{ $chatRoute }}">
                    <label for="aiInput" class="visually-hidden">Tulis pertanyaan tentang Bunga Piknik</label>
                    <textarea id="aiInput" class="form-control" rows="1" maxlength="600"
                        placeholder="Tulis pertanyaan tentang produk kami..." required></textarea>
                    <button type="submit" class="btn btn-primary ai-send-button" id="aiSend"
                        aria-label="Kirim pertanyaan">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </form>
                <div class="ai-chat-note"><i class="bi bi-shield-check me-1"></i>Percakapan hanya tersimpan sementara di
                    halaman ini dan hilang saat halaman ditutup atau dimuat ulang.</div>
                <div class="ai-error-message" id="aiError" role="alert" hidden></div>
            </div>
            <p class="ai-disclaimer"><i class="bi bi-info-circle me-1"></i>Informasi stok dapat
                berubah.@unless ($admin)
                    Untuk konfirmasi langsung, silakan hubungi penjual melalui WhatsApp.
                @endunless
            </p>
        </div>
    </section>

    <div class="modal fade" id="konfirmasiHapusChat" tabindex="-1" aria-labelledby="konfirmasiHapusChatLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h2 class="modal-title fs-5" id="konfirmasiHapusChatLabel">Mulai percakapan baru?</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body text-secondary">Percakapan saat ini akan dihapus dari halaman ini.</div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Lanjutkan chat</button>
                    <button type="button" class="btn btn-primary" id="aiConfirmClear">Hapus percakapan</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        (() => {
            const form = document.getElementById('aiForm');
            const input = document.getElementById('aiInput');
            const sendButton = document.getElementById('aiSend');
            const messagesElement = document.getElementById('aiMessages');
            const suggestions = document.getElementById('aiSuggestions');
            const errorElement = document.getElementById('aiError');
            const clearButton = document.getElementById('aiConfirmClear');
            const clearModal = document.getElementById('konfirmasiHapusChat');
            const conversation = [];

            const addMessage = (role, text) => {
                const row = document.createElement('div');
                row.className = `ai-message-row ${role === 'user' ? 'ai-message-user' : 'ai-message-assistant'}`;

                if (role !== 'user') {
                    const avatar = document.createElement('div');
                    avatar.className = 'ai-message-avatar';
                    avatar.innerHTML = '<i class="bi bi-stars"></i>';
                    row.append(avatar);
                }

                const content = document.createElement('div');
                content.className = 'ai-message-content';
                const bubble = document.createElement('div');
                bubble.className = 'ai-message-bubble';
                bubble.textContent = text;
                const time = document.createElement('span');
                time.className = 'ai-message-time';
                time.textContent = role === 'user' ? 'Anda' : 'Asisten';
                content.append(bubble, time);
                row.append(content);
                messagesElement.append(row);
                messagesElement.scrollTop = messagesElement.scrollHeight;
                return row;
            };

            input.addEventListener('input', () => {
                input.style.height = 'auto';
                input.style.height = `${Math.min(input.scrollHeight, 120)}px`;
            });

            suggestions.addEventListener('click', (event) => {
                const button = event.target.closest('.ai-suggestion');
                if (!button) return;
                input.value = button.textContent.trim();
                input.focus();
                input.dispatchEvent(new Event('input'));
            });

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const question = input.value.trim();
                if (!question || sendButton.disabled) return;

                errorElement.hidden = true;
                suggestions.hidden = true;
                conversation.push({
                    role: 'user',
                    content: question
                });
                const requestMessages = conversation.slice(-6);
                addMessage('user', question);
                input.value = '';
                input.style.height = 'auto';
                sendButton.disabled = true;
                sendButton.innerHTML =
                    '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span>';
                const typing = addMessage('model', 'Asisten sedang menyiapkan jawaban...');
                typing.classList.add('ai-message-typing');

                try {
                    const response = await fetch(form.dataset.endpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .content,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            messages: requestMessages
                        })
                    });
                    const data = await response.json();
                    typing.remove();
                    if (!response.ok) {
                        throw new Error(data.message || Object.values(data.errors || {}).flat()[0] ||
                            'Pesan belum dapat dikirim. Coba lagi sebentar.');
                    }
                    conversation.push({
                        role: 'model',
                        content: data.reply
                    });
                    addMessage('model', data.reply);
                } catch (error) {
                    typing.remove();
                    conversation.pop();
                    errorElement.textContent = error.message || 'Koneksi bermasalah. Silakan coba lagi.';
                    errorElement.hidden = false;
                    addMessage('model', @json(
                        $admin
                            ? 'Maaf, saya belum bisa menjawab saat ini. Silakan coba lagi.'
                            : 'Maaf, saya belum bisa menjawab saat ini. Kamu bisa menghubungi penjual melalui tombol WhatsApp.'));
                } finally {
                    sendButton.disabled = false;
                    sendButton.innerHTML = '<i class="bi bi-send-fill"></i>';
                    input.focus();
                }
            });

            clearButton.addEventListener('click', () => {
                conversation.splice(0, conversation.length);
                messagesElement.replaceChildren();
                addMessage('model',
                    'Halo! Saya bisa bantu mencari bunga yang tersedia atau memberi rekomendasi sesuai kebutuhanmu.'
                );
                suggestions.hidden = false;
                errorElement.hidden = true;
                input.value = '';
                input.style.height = 'auto';
                bootstrap.Modal.getOrCreateInstance(clearModal).hide();
                input.focus();
            });

            window.addEventListener('beforeunload', (event) => {
                if (conversation.length > 0) {
                    event.preventDefault();
                    event.returnValue = '';
                }
            });
        })();
    </script>
@endsection
