@extends('layouts.app')

@section('title', 'Admin Dashboard | PSSCM UPSI Attendance')

@section('content')
<div class="main-dashboard-layout">
    <div class="container">
        <div class="card">

            {{-- Header Row --}}
            <div class="header-row">
                <div>
                    <h2>Admin Dashboard</h2>
                    <p class="subtitle">
                        Urus paparan Lensa PSSCM UPSI pada halaman utama portal anda di bawah.
                    </p>
                </div>
            </div>

            {{-- Flash Messages --}}
            @if (session('image_error'))
                <div class="error">{{ session('image_error') }}</div>
            @endif

            @if (session('image_success'))
                <div class="success">{{ session('image_success') }}</div>
            @endif

            {{-- ============================================================
                 HOMEPAGE IMAGE MANAGEMENT
            ============================================================ --}}
            <div class="dashboard-section-title">
                <h2>Update Homepage Images</h2>
                <p class="subtitle">
                    Kemaskini gambar utama jawatankuasa dan 6 keping kad aktiviti di halaman utama.
                </p>
            </div>

            <div class="homepage-image-grid">
                @foreach ($images as $key => $img)
                    @php
                        $imgPath  = $img['image_path'] ?? '';
                        $hasImage = (!empty($imgPath) && file_exists(public_path($imgPath)));
                    @endphp

                    <div class="homepage-image-card">
                        <h3>{{ $img['title'] }}</h3>

                        {{-- Image preview --}}
                        @if ($hasImage)
                            <div class="homepage-preview">
                                <img src="{{ asset($imgPath) }}" alt="{{ $img['title'] }}">
                            </div>
                        @else
                            <div class="empty">Empty</div>
                        @endif

                        {{-- Upload Form --}}
                        <form
                            method="POST"
                            action="{{ route('admin.dashboard.image.update') }}"
                            enctype="multipart/form-data"
                        >
                            @csrf
                            <input type="hidden" name="image_key" value="{{ $key }}">

                            <div class="upload-box {{ $hasImage ? 'upload-locked' : '' }}">
                                <input
                                    type="file"
                                    name="image"
                                    id="file_{{ $key }}"
                                    class="input-file-hidden"
                                    accept="image/png, image/jpeg, image/webp"
                                    required
                                    onchange="updateFileName(this, 'span_{{ $key }}')"
                                    {{ $hasImage ? 'disabled' : '' }}
                                >

                                <label 
                                    for="{{ $hasImage ? '' : 'file_' . $key }}" 
                                    class="custom-upload-btn {{ $hasImage ? 'upload-disabled' : '' }}"
                                >
                                    📁 Choose Image
                                </label>

                                <span id="span_{{ $key }}" class="file-name-text">
                                    {{ $hasImage ? 'Image already uploaded' : 'No file chosen' }}
                                </span>
                            </div>

                            <div class="action-buttons">
                                <button 
                                    type="submit" 
                                    class="btn-primary {{ $hasImage ? 'upload-disabled' : '' }}"
                                    {{ $hasImage ? 'disabled' : '' }}
                                >
                                    Update
                                </button>

                                @if ($hasImage)
                                    <button
                                        type="submit"
                                        name="clear_homepage_image"
                                        value="1"
                                        class="btn-clear-image"
                                        formaction="{{ route('admin.dashboard.image.clear') }}"
                                        formnovalidate
                                        onclick="return confirm('Adakah anda pasti untuk padam gambar ini?')"
                                    >
                                        🗑️ Clear
                                    </button>
                                @else
                                    <button
                                        type="button"
                                        class="btn-clear-image"
                                        style="opacity: 0.4; cursor: not-allowed;"
                                        disabled
                                    >
                                        🗑️ Clear
                                    </button>
                                @endif
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="note">
                Allowed image type: JPG, PNG, WEBP. Maximum size: 5MB.
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Fungsi Kemaskini Nama Teks Fail Terpilih
    function updateFileName(input, spanId) {
        const span = document.getElementById(spanId);
        if (input.files && input.files.length > 0) {
            span.textContent = input.files[0].name;
            span.style.color = '#28a745';
            span.style.fontWeight = 'bold';
        } else {
            span.textContent = 'No file chosen';
            span.style.color = '';
            span.style.fontWeight = '';
        }
    }
</script>
@endsection
