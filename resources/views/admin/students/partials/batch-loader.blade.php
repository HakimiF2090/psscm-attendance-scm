<script>
var intakeSelect = document.getElementById('intakeSelect');
var batchSelect = document.getElementById('batchSelect');

function loadBatches(intakeId, selectedBatchId = '') {
    if (intakeId === '') {
        batchSelect.innerHTML = '<option value="">-- Select Intake First --</option>';
        return;
    }

    batchSelect.innerHTML = '<option value="">Loading batch...</option>';

    fetch('{{ route('admin.students.batches') }}?intake_id=' + encodeURIComponent(intakeId), {
        headers: { 'Accept': 'text/html' }
    })
    .then(response => response.text())
    .then(html => {
        batchSelect.innerHTML = html;
        if (selectedBatchId !== '') {
            batchSelect.value = selectedBatchId;
        }
    })
    .catch(() => {
        batchSelect.innerHTML = '<option value="">Failed to load batch</option>';
    });
}

intakeSelect.addEventListener('change', function() {
    loadBatches(this.value);
});

window.addEventListener('load', function() {
    var selectedIntakeId = intakeSelect.value;
    var selectedBatchId = batchSelect.getAttribute('data-selected-batch');
    if (selectedIntakeId !== '') {
        loadBatches(selectedIntakeId, selectedBatchId);
    }
});
</script>
