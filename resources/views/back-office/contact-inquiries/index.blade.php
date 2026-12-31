<x-app-layout>
    @section('title', 'Contact Inquiries - '.config('app.name', 'Laravel'))

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="fw-bold mb-1">Contact Inquiries</h4>
                    <p class="text-muted mb-0">Track website messages and record when you have replied.</p>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Contact</th>
                                <th>Message</th>
                                <th>Received</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($contactInquiries as $inquiry)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $inquiry->name }}</div>
                                        @if ($inquiry->email)
                                            <div><a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></div>
                                        @endif
                                        @if ($inquiry->phone)
                                            <div><a href="tel:{{ $inquiry->phone }}">{{ $inquiry->phone }}</a></div>
                                        @endif
                                    </td>
                                    <td style="min-width: 240px; white-space: pre-line;">{{ $inquiry->message }}</td>
                                    <td>{{ $inquiry->created_at?->format('d M Y, h:i A') }}</td>
                                    <td>
                                        <span class="badge rounded-pill {{ $inquiry->status === 'replied' ? 'bg-label-success' : 'bg-label-warning' }}">
                                            {{ ucfirst($inquiry->status) }}
                                        </span>
                                        @if ($inquiry->replied_at)
                                            <div class="small text-muted mt-1">{{ $inquiry->replied_at->format('d M Y, h:i A') }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        @can('contact_inquiry-edit')
                                            <button
                                                type="button"
                                                class="btn btn-sm {{ $inquiry->status === 'replied' ? 'btn-label-secondary' : 'btn-primary' }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#contact-reply-modal"
                                                data-action="{{ route('back-office.contact-inquiries.update-status', $inquiry) }}"
                                                data-status="{{ $inquiry->status }}"
                                                data-notes="{{ $inquiry->reply_notes }}"
                                                data-name="{{ $inquiry->name }}"
                                            >
                                                <i class="ti ti-message-reply me-1"></i>{{ $inquiry->status === 'replied' ? 'Update reply' : 'Reply' }}
                                            </button>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No contact inquiries received yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($contactInquiries->hasPages())
                    <div class="card-footer">{{ $contactInquiries->links() }}</div>
                @endif
            </div>
        </div>
    </div>

    <div class="modal fade" id="contact-reply-modal" tabindex="-1" aria-labelledby="contact-reply-modal-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="contact-reply-form" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <div>
                            <h5 class="modal-title" id="contact-reply-modal-title">Record reply</h5>
                            <div class="small text-muted" id="contact-reply-recipient"></div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="contact-inquiry-status" class="form-label">Follow-up status</label>
                            <select id="contact-inquiry-status" name="status" class="form-select" required>
                                <option value="pending">Pending reply</option>
                                <option value="replied">Replied</option>
                            </select>
                        </div>
                        <div>
                            <label for="contact-inquiry-reply-notes" class="form-label">Reply or follow-up note</label>
                            <textarea id="contact-inquiry-reply-notes" name="reply_notes" class="form-control" rows="5" maxlength="2000" placeholder="Record what you replied or the next follow-up step"></textarea>
                            <div class="form-text">This note is saved for staff and is not sent to the customer.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save follow-up</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('js')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modal = document.getElementById('contact-reply-modal');
                const form = document.getElementById('contact-reply-form');

                modal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    form.action = button.dataset.action;
                    document.getElementById('contact-inquiry-status').value = button.dataset.status;
                    document.getElementById('contact-inquiry-reply-notes').value = button.dataset.notes || '';
                    document.getElementById('contact-reply-recipient').textContent = button.dataset.name;
                });
            });
        </script>
    @endpush
</x-app-layout>
