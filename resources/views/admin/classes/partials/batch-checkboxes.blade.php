@if ($batches->isNotEmpty())
    @foreach ($batches as $batch)
        <label style="display:block; margin-bottom: 6px;">
            <input
                type="checkbox"
                name="batches[]"
                value="{{ $batch->id }}"
                {{ in_array($batch->id, $selectedBatches ?? []) ? 'checked' : '' }}
            >
            {{ $batch->batch_no }}
        </label>
    @endforeach
@else
    <div class="empty-small">No batch found for selected intake.</div>
@endif
