@extends('layouts.app')

@section('title', 'Batch List | PSSCM UPSI Attendance')

@section('styles')
<style>
    .latest-badge {
        margin-left: 6px;
        padding: 2px 7px;
        font-size: 10px;
        border-radius: 999px;
        background: linear-gradient(135deg, #28a745, #20c997);
        color: #fff;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        vertical-align: middle;
        white-space: nowrap;
        position: relative;
        transform: translateY(-6px);
    }

    @media (max-width: 430px) {
        .responsive-table td,
        .responsive-table td strong {
            font-size: 13px !important;
            line-height: 1.4;
        }

        .badge {
            font-size: 11px !important;
            padding: 3px 6px;
        }

        .latest-badge {
            font-size: 9px !important;
            padding: 2px 6px;
            transform: translateY(0px) !important;
        }

        .btn-delete{
            font-size: 12px !important;
            padding: 4px 8px;
        }
    }
</style>
@endsection

@section('content')
<div class="center-container">
    <div class="card">

        <div class="header-row">
            <div>
                <h2>Batch List</h2>

                <div class="subtitle">
                    Latest active batch:
                    <strong>Batch {{ $latestBatch->batch_no ?? '-' }}</strong>
                </div>
            </div>

            <a href="{{ route('admin.batches.create') }}" class="btn-primary">+ Add New Batch</a>
        </div>

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        @if ($batches->isNotEmpty())
            <div class="table-wrapper">
                <table class="responsive-table">
                    <tr>
                        <th>No</th>
                        <th>Batch No</th>
                        <th>Intake / Sesi</th>
                        <th>Action</th>
                    </tr>

                    @foreach ($batches as $batch)
                        <tr id="row-{{ $batch->id }}" style="{{ $latestBatch && $batch->id === $latestBatch->id ? 'background:#fff3cd;' : '' }}">
                            <td data-label="No">{{ $loop->iteration }}</td>

                            <td data-label="Batch No">
                                <strong>Batch {{ $batch->batch_no }}</strong>

                                @if ($latestBatch && $batch->id === $latestBatch->id)
                                    <span class="latest-badge">LATEST</span>
                                @endif
                            </td>

                            <td data-label="Intake / Sesi">
                                @if ($batch->intakes->isNotEmpty())
                                    <div class="badge-list">
                                        @foreach ($batch->intakes as $intake)
                                            <span class="badge">{{ $intake->year }} - Sesi {{ $intake->sesi }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    -
                                @endif
                            </td>

                            <td data-label="Action">
                                <div class="action">

                                    <form method="POST" action="{{ route('admin.batches.destroy', $batch->id) }}" style="display:inline;" onsubmit="return confirm('Delete this batch?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        @else
            <div class="empty">
                No batch record found.
            </div>
        @endif

        <a href="{{ route('admin.dashboard') }}" class="back-link">← Back to Dashboard</a>
    </div>
</div>
@endsection
