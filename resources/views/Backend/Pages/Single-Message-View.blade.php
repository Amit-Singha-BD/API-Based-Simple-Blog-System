@extends('Backend.Layout.MasterLayout')

@section('content')
    <div class="msg-view-container admin-reveal">
        <div class="d-flex align-items-center mb-4">
            <div>
                <h4 class="text-white fw-bold mb-1">Message Details</h4>
                <p class="text-secondary small">Read and manage inquiries from your users.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="blogapp-card mb-4">
                    <div class="text-center py-3">
                        <div class="msg-user-icon mb-3">
                            <i class="fas fa-user-circle fa-4x text-info opacity-50"></i>
                        </div>
                        <h5 class="text-white fw-bold mb-1">{{ $message->user_name }}</h5>
                        <p class="text-secondary small">{{ $message->email }}</p>

                        <div class="mt-3">
                            <label class="d-block text-secondary small mb-2 uppercase tracking-wider">Message Status</label>
                            @if ($message->status == 'read')
                                <span
                                    class="badge bg-success bg-opacity-10 text-light border border-success border-opacity-25 px-3 py-2">
                                    <i class="fas fa-check-double me-1"></i> Read
                                </span>
                            @else
                                <span
                                    class="badge bg-warning bg-opacity-10 text-light border border-warning border-opacity-25 px-3 py-2">
                                    <i class="fas fa-envelope me-1"></i> Unread
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="blogapp-card h-100">
                    <div class="msg-content-header mb-4">
                        <label class="text-info small fw-bold text-uppercase mb-1 d-block">Subject Line</label>
                        <h3 class="text-white fw-bold">{{ $message->subject }}</h3>
                    </div>

                    <hr class="opacity-10 my-4">

                    <div class="msg-body-area">
                        <label class="text-info small fw-bold text-uppercase mb-3 d-block">Message Body</label>
                        <div class="text-light p-4 rounded-3 bg-opacity-5"
                            style="line-height: 1.8; min-height: 250px;">
                            {{ $message->message }}
                        </div>
                    </div>

                    <div class="mt-5 d-flex gap-5">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary small">Received Date : </span>
                            <span class="text-white small px-2">{{ $message->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-secondary small">Time : </span>
                            <span class="text-white small px-2">{{ $message->created_at->format('h:i A') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
