@extends('admintemplate')
@section('title', 'Send Mail')

@section('content')
    @php
        $totalUsers = $totalUsers ?? $users->count();
        $selectedEmail = old('email');
    @endphp

    <style>
        .mail-page {
            max-width: 1180px;
            margin: 24px auto;
            color: #e8e8e8;
        }

        .mail-shell {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(300px, 0.85fr);
            gap: 18px;
            align-items: start;
        }

        .mail-panel,
        .preview-panel {
            background: #151515;
            border: 1px solid rgba(218, 165, 32, 0.28);
            border-radius: 8px;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.28);
        }

        .mail-panel {
            padding: 22px;
        }

        .mail-header {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: flex-start;
            margin-bottom: 18px;
        }

        .mail-header h2,
        .preview-panel h3 {
            margin: 0;
            color: #DAA520;
            font-size: 1.35rem;
            line-height: 1.25;
            font-weight: 800;
        }

        .mail-header p {
            margin: 6px 0 0;
            color: #bdbdbd;
            line-height: 1.45;
        }

        .mail-stat {
            min-width: 132px;
            padding: 12px;
            border-radius: 8px;
            background: #202020;
            border: 1px solid rgba(255, 255, 255, 0.08);
            text-align: center;
        }

        .mail-stat strong {
            display: block;
            color: #fff;
            font-size: 1.5rem;
            line-height: 1;
        }

        .mail-stat span {
            display: block;
            margin-top: 5px;
            color: #DAA520;
            font-weight: 800;
            font-size: 0.8rem;
            text-transform: uppercase;
        }

        .notice {
            margin-bottom: 14px;
            padding: 12px 14px;
            border-radius: 8px;
            font-weight: 700;
        }

        .notice.success {
            background: rgba(40, 167, 69, 0.16);
            color: #9ff0ad;
            border: 1px solid rgba(40, 167, 69, 0.35);
        }

        .notice.error {
            background: rgba(231, 76, 60, 0.16);
            color: #ffb0a8;
            border: 1px solid rgba(231, 76, 60, 0.35);
        }

        .form-grid {
            display: grid;
            gap: 16px;
        }

        .field-group label,
        .template-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #f5f5f5;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .field-group label i,
        .template-label i {
            color: #DAA520;
        }

        .field-control {
            width: 100%;
            min-height: 48px;
            border-radius: 8px;
            border: 1px solid rgba(218, 165, 32, 0.32);
            background: #202020;
            color: #fff;
            padding: 0 14px;
            font-size: 0.96rem;
            outline: none;
        }

        textarea.field-control {
            min-height: 180px;
            padding: 13px 14px;
            resize: vertical;
            line-height: 1.55;
        }

        .field-control:focus {
            border-color: #DAA520;
            box-shadow: 0 0 0 3px rgba(218, 165, 32, 0.12);
        }

        .field-foot {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 7px;
            color: #aaa;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .template-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .template-btn {
            min-height: 42px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            background: #202020;
            color: #e8e8e8;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 10px;
        }

        .template-btn:hover {
            border-color: #DAA520;
            color: #DAA520;
        }

        .send-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .send-btn,
        .reset-btn {
            min-height: 48px;
            border-radius: 8px;
            font-weight: 900;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 0 18px;
            cursor: pointer;
            text-decoration: none;
        }

        .send-btn {
            flex: 1;
            border: 0;
            background: #DAA520;
            color: #090909;
        }

        .send-btn:hover {
            background: #f2bd2f;
        }

        .reset-btn {
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: #232323;
            color: #fff;
        }

        .preview-panel {
            position: sticky;
            top: 86px;
            overflow: hidden;
        }

        .preview-head {
            padding: 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .preview-badge {
            min-height: 32px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 0 10px;
            border-radius: 8px;
            background: rgba(218, 165, 32, 0.14);
            color: #DAA520;
            font-weight: 900;
            font-size: 0.82rem;
        }

        .preview-card {
            margin: 18px;
            border-radius: 8px;
            background: #f8f8f8;
            color: #222;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.08);
        }

        .preview-top {
            background: #111;
            color: #DAA520;
            padding: 16px;
            font-weight: 900;
        }

        .preview-body {
            padding: 18px;
        }

        .preview-subject {
            margin: 0 0 10px;
            color: #111;
            font-size: 1.1rem;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .preview-message {
            min-height: 150px;
            white-space: pre-wrap;
            line-height: 1.55;
            color: #444;
            overflow-wrap: anywhere;
        }

        .recipient-summary {
            margin: 0 18px 18px;
            display: grid;
            gap: 8px;
        }

        .summary-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            min-height: 38px;
            padding: 0 12px;
            border-radius: 8px;
            background: #202020;
            color: #d9d9d9;
            font-weight: 700;
        }

        .summary-row span:last-child {
            color: #DAA520;
            text-align: right;
            overflow-wrap: anywhere;
        }

        @media (max-width: 980px) {
            .mail-shell {
                grid-template-columns: 1fr;
            }

            .preview-panel {
                position: static;
            }
        }

        @media (max-width: 640px) {
            .mail-page {
                margin: 12px auto;
            }

            .mail-panel {
                padding: 16px;
            }

            .mail-header,
            .send-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .mail-stat {
                width: 100%;
            }

            .template-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="mail-page">
        <div class="mail-shell">
            <section class="mail-panel">
                <div class="mail-header">
                    <div>
                        <h2>Send Mail</h2>
                        <p>Create a clear announcement, choose the audience, preview it, then send.</p>
                    </div>
                    <div class="mail-stat">
                        <strong>{{ $totalUsers }}</strong>
                        <span>Users</span>
                    </div>
                </div>

                @if (session('success'))
                    <div class="notice success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="notice error">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="notice error">Please fix the highlighted fields and try again.</div>
                @endif

                <form action="{{ route('admin.mail.send') }}" method="POST" class="form-grid" id="mailForm">
                    @csrf

                    <div class="field-group">
                        <label for="email"><i class="material-symbols-outlined">group</i> Recipients</label>
                        <select name="email" id="email" class="field-control" required>
                            <option value="">Select recipient</option>
                            <option value="all" data-label="All users" data-count="{{ $totalUsers }}" @selected($selectedEmail === 'all')>
                                All users ({{ $totalUsers }})
                            </option>
                            @foreach ($users as $user)
                                <option value="{{ $user->email }}" data-label="{{ $user->name }} - {{ $user->email }}" data-count="1" @selected($selectedEmail === $user->email)>
                                    {{ $user->name }} - {{ $user->email }}{{ $user->role ? ' (' . ucfirst($user->role) . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <div class="field-foot">
                            <span>{{ $errors->first('email') ?: 'Choose one user or broadcast to everyone.' }}</span>
                            <span id="recipientCount">0 selected</span>
                        </div>
                    </div>

                    <div>
                        <div class="template-label"><i class="material-symbols-outlined">bolt</i> Quick Templates</div>
                        <div class="template-grid">
                            <button type="button" class="template-btn" data-subject="Today special menu update"
                                data-message="Hello, we have updated today special menu. Visit R Menu and place your order now.">
                                <i class="material-symbols-outlined">restaurant_menu</i>
                                Menu Update
                            </button>
                            <button type="button" class="template-btn" data-subject="Order status information"
                                data-message="Hello, this is an update from R Menu about your order. Please check your account for the latest order status.">
                                <i class="material-symbols-outlined">receipt_long</i>
                                Order Update
                            </button>
                            <button type="button" class="template-btn" data-subject="Important message from R Menu"
                                data-message="Hello, we wanted to share an important update with you. Thank you for being part of R Menu.">
                                <i class="material-symbols-outlined">campaign</i>
                                Announcement
                            </button>
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="subject"><i class="material-symbols-outlined">subject</i> Subject</label>
                        <input type="text" name="subject" id="subject" class="field-control"
                            placeholder="Enter a short, clear subject" maxlength="255" value="{{ old('subject') }}" required>
                        <div class="field-foot">
                            <span>{{ $errors->first('subject') ?: 'This appears as the email subject line.' }}</span>
                            <span id="subjectCount">0 / 255</span>
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="message"><i class="material-symbols-outlined">mail</i> Message</label>
                        <textarea name="message" id="message" class="field-control" maxlength="5000"
                            placeholder="Write the message users should receive..." required>{{ old('message') }}</textarea>
                        <div class="field-foot">
                            <span>{{ $errors->first('message') ?: 'Use simple language. The live preview updates automatically.' }}</span>
                            <span id="messageCount">0 / 5000</span>
                        </div>
                    </div>

                    <div class="send-actions">
                        <button type="submit" class="send-btn" id="sendBtn">
                            <i class="material-symbols-outlined">send</i>
                            Send Mail
                        </button>
                        <a href="{{ route('admin.mail.form') }}" class="reset-btn">
                            <i class="material-symbols-outlined">restart_alt</i>
                            Reset
                        </a>
                    </div>
                </form>
            </section>

            <aside class="preview-panel" aria-label="Email preview">
                <div class="preview-head">
                    <h3>Live Preview</h3>
                    <span class="preview-badge"><i class="material-symbols-outlined">visibility</i> Preview</span>
                </div>

                <div class="preview-card">
                    <div class="preview-top">R Menu</div>
                    <div class="preview-body">
                        <h4 class="preview-subject" id="previewSubject">Your subject will appear here</h4>
                        <div class="preview-message" id="previewMessage">Start typing your message to preview it here.</div>
                    </div>
                </div>

                <div class="recipient-summary">
                    <div class="summary-row">
                        <span>Recipients</span>
                        <span id="previewRecipients">Not selected</span>
                    </div>
                    <div class="summary-row">
                        <span>Status</span>
                        <span>Ready to compose</span>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <script>
        const emailSelect = document.getElementById('email');
        const subjectInput = document.getElementById('subject');
        const messageInput = document.getElementById('message');
        const subjectCount = document.getElementById('subjectCount');
        const messageCount = document.getElementById('messageCount');
        const recipientCount = document.getElementById('recipientCount');
        const previewSubject = document.getElementById('previewSubject');
        const previewMessage = document.getElementById('previewMessage');
        const previewRecipients = document.getElementById('previewRecipients');
        const sendBtn = document.getElementById('sendBtn');

        function selectedOption() {
            return emailSelect.options[emailSelect.selectedIndex];
        }

        function updatePreview() {
            const subject = subjectInput.value.trim();
            const message = messageInput.value.trim();
            const option = selectedOption();
            const recipientLabel = option && option.value ? option.dataset.label : 'Not selected';
            const count = option && option.value ? option.dataset.count : 0;

            subjectCount.textContent = `${subjectInput.value.length} / 255`;
            messageCount.textContent = `${messageInput.value.length} / 5000`;
            recipientCount.textContent = count > 0 ? `${count} selected` : '0 selected';
            previewRecipients.textContent = recipientLabel;
            previewSubject.textContent = subject || 'Your subject will appear here';
            previewMessage.textContent = message || 'Start typing your message to preview it here.';
        }

        document.querySelectorAll('.template-btn').forEach((button) => {
            button.addEventListener('click', () => {
                subjectInput.value = button.dataset.subject;
                messageInput.value = button.dataset.message;
                updatePreview();
                messageInput.focus();
            });
        });

        [emailSelect, subjectInput, messageInput].forEach((element) => {
            element.addEventListener('input', updatePreview);
            element.addEventListener('change', updatePreview);
        });

        document.getElementById('mailForm').addEventListener('submit', () => {
            sendBtn.disabled = true;
            sendBtn.innerHTML = '<i class="material-symbols-outlined">hourglass_top</i> Sending...';
        });

        updatePreview();
    </script>
@endsection
