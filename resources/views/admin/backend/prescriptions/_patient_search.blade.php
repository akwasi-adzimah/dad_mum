@php
    $selectedPatientId = old('patient_id', $selectedPatientId ?? null);
    $selectedPatient = $patients->firstWhere('id', (int) $selectedPatientId);
    $selectedPatientLabel = $selectedPatient
        ? trim($selectedPatient->name . ($selectedPatient->patient_code ? ' (' . $selectedPatient->patient_code . ')' : ''))
        : '';
@endphp

<div class="col-md-6">
    <label for="patient_search" class="form-label">Patient</label>
    <div class="position-relative" id="patient-search-wrapper">
        <input
            type="text"
            id="patient_search"
            class="form-control @error('patient_id') is-invalid @enderror"
            placeholder="Search patient by name or code"
            value="{{ $selectedPatientLabel }}"
            autocomplete="off"
            {{ $patients->isEmpty() ? 'disabled' : '' }}
        >
        <input type="hidden" id="patient_id" name="patient_id" value="{{ $selectedPatientId }}">
        <div
            id="patient_search_results"
            class="list-group position-absolute w-100 shadow-sm"
            style="top: calc(100% + 4px); z-index: 1050; display: none; max-height: 240px; overflow-y: auto;"
        >
            @foreach ($patients as $patient)
                @php
                    $patientLabel = trim($patient->name . ($patient->patient_code ? ' (' . $patient->patient_code . ')' : ''));
                    $patientSearchText = strtolower(trim(
                        $patient->name . ' ' .
                        ($patient->patient_code ?? '') . ' ' .
                        ($patient->phone ?? '')
                    ));
                @endphp
                <button
                    type="button"
                    class="list-group-item list-group-item-action patient-search-option"
                    data-id="{{ $patient->id }}"
                    data-label="{{ $patientLabel }}"
                    data-search="{{ $patientSearchText }}"
                >
                    <div class="fw-medium">{{ $patient->name }}</div>
                    <small class="text-muted">
                        {{ $patient->patient_code ?: 'No code' }}{{ $patient->phone ? ' | ' . $patient->phone : '' }}
                    </small>
                </button>
            @endforeach
            <div id="patient_search_empty" class="list-group-item text-muted" style="display: none;">
                No matching patient found.
            </div>
        </div>
    </div>
    <div class="form-text">Type a patient name, code, or phone number to search.</div>
    @error('patient_id')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var wrapper = document.getElementById('patient-search-wrapper');
        var searchInput = document.getElementById('patient_search');
        var hiddenInput = document.getElementById('patient_id');
        var results = document.getElementById('patient_search_results');
        var emptyState = document.getElementById('patient_search_empty');

        if (!wrapper || !searchInput || !hiddenInput || !results || searchInput.disabled) {
            return;
        }

        var options = Array.from(results.querySelectorAll('.patient-search-option'));

        function showResults() {
            results.style.display = 'block';
        }

        function hideResults() {
            results.style.display = 'none';
        }

        function filterOptions() {
            var query = searchInput.value.trim().toLowerCase();
            var visibleCount = 0;

            options.forEach(function (option) {
                var matches = !query || option.dataset.search.indexOf(query) !== -1;
                option.style.display = matches ? 'block' : 'none';

                if (matches) {
                    visibleCount += 1;
                }
            });

            emptyState.style.display = visibleCount === 0 ? 'block' : 'none';

            if (document.activeElement === searchInput) {
                showResults();
            }
        }

        function selectOption(option) {
            searchInput.value = option.dataset.label;
            hiddenInput.value = option.dataset.id;
            hideResults();
        }

        searchInput.addEventListener('focus', function () {
            filterOptions();
        });

        searchInput.addEventListener('input', function () {
            hiddenInput.value = '';
            filterOptions();
        });

        options.forEach(function (option) {
            option.addEventListener('click', function () {
                selectOption(option);
            });
        });

        document.addEventListener('click', function (event) {
            if (!wrapper.contains(event.target)) {
                hideResults();
            }
        });

        searchInput.addEventListener('blur', function () {
            window.setTimeout(function () {
                if (!hiddenInput.value) {
                    searchInput.value = '';
                }
            }, 150);
        });
    });
</script>
