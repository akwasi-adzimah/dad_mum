@php
    $existingPurchase = $purchase ?? null;
    $oldItems = old('items');

    if ($oldItems === null && $existingPurchase) {
        $oldItems = $existingPurchase->items->map(function ($item) {
            return [
                'drug_id' => $item->drug_id,
                'cost' => number_format((float) $item->cost, 2, '.', ''),
                'quantity' => $item->quantity,
            ];
        })->toArray();
    }

    $purchaseItems = $oldItems ?? [];

    if (empty($purchaseItems)) {
        $purchaseItems = [['drug_id' => '', 'cost' => '', 'quantity' => 1]];
    }

    $itemKeys = array_keys($purchaseItems);
    $nextIndex = empty($itemKeys) ? 0 : max(array_map('intval', $itemKeys)) + 1;
    $existingQuantities = $existingPurchase
        ? $existingPurchase->items->groupBy('drug_id')->map(fn ($items) => $items->sum('quantity'))
        : collect();

    $drugInventory = $drugs->map(function ($drug) use ($existingQuantities) {
        $baseStock = (int) $drug->stock - (int) ($existingQuantities[$drug->id] ?? 0);

        return [
            'id' => $drug->id,
            'name' => $drug->name,
            'cost' => number_format((float) $drug->cost, 2, '.', ''),
            'stock' => max(0, $baseStock),
        ];
    })->values();

    $initialGrandTotal = collect($purchaseItems)->sum(function ($item) {
        return (float) ($item['cost'] ?? 0) * (int) ($item['quantity'] ?? 0);
    });

    $canSubmit = $suppliers->isNotEmpty() && $drugs->isNotEmpty();
@endphp

@include('admin.backend.partials.colorful-form-styles')

@php
    $pageSubtitle = $existingPurchase
        ? 'Adjust supplier details, item lines, and totals while keeping stock changes in sync.'
        : 'Capture supplier, item, and quantity details with automatic total calculation.';
    $panelSubtitle = $existingPurchase
        ? 'Update the purchase header and line items below. Totals recalculate automatically.'
        : 'Enter the purchase header and add each drug line below. Totals recalculate automatically.';
@endphp

<div class="content entry-page" style="--entry-primary: #29aa85; --entry-secondary: #537aef; --entry-primary-rgb: 41, 170, 133; --entry-soft: rgba(41, 170, 133, 0.14);">

    <!-- Start Content-->
    <div class="container-xxl">

        <div class="entry-hero">
            <div class="d-flex align-items-lg-center justify-content-between gap-3 flex-lg-row flex-column">
                <div>
                    <span class="entry-hero__eyebrow">Purchase Workflow</span>
                    <h4 class="entry-hero__title">{{ $title }}</h4>
                    <p class="entry-hero__subtitle">{{ $pageSubtitle }}</p>
                </div>

                <a href="{{ route('all.purchases') }}" class="btn entry-link-btn">View Purchases</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-4">
                <div class="card entry-mini-card entry-mini-card--green">
                    <div class="card-body">
                        <span class="entry-mini-label">Suppliers</span>
                        <span class="entry-mini-value">{{ number_format($suppliers->count()) }}</span>
                        <span class="entry-mini-hint">Available for this purchase</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card entry-mini-card entry-mini-card--blue">
                    <div class="card-body">
                        <span class="entry-mini-label">Drugs</span>
                        <span class="entry-mini-value">{{ number_format($drugs->count()) }}</span>
                        <span class="entry-mini-hint">Available for purchase lines</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card entry-mini-card entry-mini-card--amber">
                    <div class="card-body">
                        <span class="entry-mini-label">Grand Total</span>
                        <span class="entry-mini-value">{{ number_format($initialGrandTotal, 2) }}</span>
                        <span class="entry-mini-hint">Updates automatically from item lines</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card entry-panel">
                    <div class="card-header">
                        <div class="entry-panel-title">{{ $title }}</div>
                        <div class="entry-panel-text">{{ $panelSubtitle }}</div>
                    </div>

                    <div class="card-body">
                        <div class="entry-callout mb-4">
                            <strong>Stock note:</strong> every saved line increases drug stock, and the displayed grand total is calculated from unit cost multiplied by quantity.
                        </div>

                        <form action="{{ $action }}" method="POST" class="row g-3 entry-form">
                            @csrf

                            @if ($errors->any())
                                <div class="col-12">
                                    <div class="alert alert-danger mb-0">
                                        Please fix the highlighted fields and submit again.
                                    </div>
                                </div>
                            @endif

                            @if ($suppliers->isEmpty())
                                <div class="col-12">
                                    <div class="alert alert-warning mb-0">
                                        No suppliers found. <a href="{{ route('add.supplier') }}" class="alert-link">Add a supplier first</a>.
                                    </div>
                                </div>
                            @endif

                            @if ($drugs->isEmpty())
                                <div class="col-12">
                                    <div class="alert alert-warning mb-0">
                                        No drugs found. <a href="{{ route('add.drug') }}" class="alert-link">Add a drug first</a>.
                                    </div>
                                </div>
                            @endif

                            <div class="col-md-4">
                                <label for="date" class="form-label">Purchase Date</label>
                                <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date', optional($existingPurchase?->date)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="supplier_id" class="form-label">Supplier</label>
                                <select class="form-select @error('supplier_id') is-invalid @enderror" id="supplier_id" name="supplier_id" required>
                                    <option value="">Select Supplier</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" @selected(old('supplier_id', $existingPurchase?->supplier_id) == $supplier->id)>
                                            {{ $supplier->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('supplier_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="grand_total_display" class="form-label">Grand Total</label>
                                <input type="text" class="form-control" id="grand_total_display" value="{{ number_format($initialGrandTotal, 2, '.', '') }}" readonly>
                                <div class="form-text">Calculated automatically from the purchase items below.</div>
                            </div>

                            <div class="col-12">
                                <label for="note" class="form-label">Note</label>
                                <textarea class="form-control @error('note') is-invalid @enderror" id="note" name="note" rows="3" placeholder="Optional note about this purchase">{{ old('note', $existingPurchase?->note) }}</textarea>
                                @error('note')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div>
                                        <h6 class="mb-0">Purchase Items</h6>
                                        <small class="text-muted">Select each drug, confirm the unit cost, and set the quantity.</small>
                                    </div>
                                    <button type="button" id="add-item-row" class="btn entry-outline-btn btn-sm" @disabled($drugs->isEmpty())>
                                        Add Item
                                    </button>
                                </div>

                                @error('items')
                                    <div class="text-danger small mb-2">{{ $message }}</div>
                                @enderror

                                <div class="table-responsive entry-table-shell">
                                    <table class="table table-bordered align-middle entry-table">
                                        <thead>
                                            <tr>
                                                <th style="min-width: 220px;">Drug</th>
                                                <th style="min-width: 140px;">Unit Cost</th>
                                                <th style="min-width: 140px;">Base Stock</th>
                                                <th style="min-width: 140px;">Quantity</th>
                                                <th style="min-width: 140px;">Subtotal</th>
                                                <th style="width: 80px;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="purchase-items-body" data-next-index="{{ $nextIndex }}">
                                            @foreach ($purchaseItems as $index => $item)
                                                @php
                                                    $selectedDrug = $drugInventory->firstWhere('id', (int) ($item['drug_id'] ?? 0));
                                                    $lineCost = $item['cost'] ?? ($selectedDrug['cost'] ?? '');
                                                    $lineQuantity = $item['quantity'] ?? 1;
                                                    $lineSubtotal = number_format(((float) $lineCost) * ((int) $lineQuantity), 2, '.', '');
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <select name="items[{{ $index }}][drug_id]" class="form-select drug-select @error("items.$index.drug_id") is-invalid @enderror" required>
                                                            <option value="">Select Drug</option>
                                                            @foreach ($drugs as $drug)
                                                                <option value="{{ $drug->id }}" @selected(($item['drug_id'] ?? '') == $drug->id)>
                                                                    {{ $drug->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error("items.$index.drug_id")
                                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                    <td>
                                                        <input type="number" step="0.01" min="0" name="items[{{ $index }}][cost]" class="form-control cost-input @error("items.$index.cost") is-invalid @enderror" value="{{ $lineCost }}" required>
                                                        @error("items.$index.cost")
                                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control current-stock-input" value="{{ $selectedDrug['stock'] ?? '' }}" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="number" min="1" name="items[{{ $index }}][quantity]" class="form-control quantity-input @error("items.$index.quantity") is-invalid @enderror" value="{{ $lineQuantity }}" required>
                                                        @error("items.$index.quantity")
                                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control subtotal-input" value="{{ $lineSubtotal }}" readonly>
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-danger btn-sm remove-item-row">Remove</button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="entry-action-row">
                                    <a href="{{ route('all.purchases') }}" class="btn entry-secondary-btn">View Purchases</a>
                                    <button class="btn entry-submit-btn" type="submit" @disabled(!$canSubmit)>{{ $submitLabel }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var itemsBody = document.getElementById('purchase-items-body');
        var addRowButton = document.getElementById('add-item-row');
        var grandTotalInput = document.getElementById('grand_total_display');
        var drugs = @json($drugInventory);

        if (!itemsBody || !addRowButton || !grandTotalInput) {
            return;
        }

        var nextIndex = Number(itemsBody.dataset.nextIndex || itemsBody.children.length || 0);
        var drugMap = {};

        drugs.forEach(function (drug) {
            drugMap[String(drug.id)] = drug;
        });

        function escapeHtml(value) {
            return String(value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function buildDrugOptions(selectedValue) {
            var options = '<option value=\"\">Select Drug</option>';

            drugs.forEach(function (drug) {
                var isSelected = String(selectedValue || '') === String(drug.id) ? ' selected' : '';
                options += '<option value=\"' + drug.id + '\"' + isSelected + '>' + escapeHtml(drug.name) + '</option>';
            });

            return options;
        }

        function createRow(index) {
            return [
                '<tr>',
                '<td><select name=\"items[' + index + '][drug_id]\" class=\"form-select drug-select\" required>',
                buildDrugOptions(''),
                '</select></td>',
                '<td><input type=\"number\" step=\"0.01\" min=\"0\" name=\"items[' + index + '][cost]\" class=\"form-control cost-input\" required></td>',
                '<td><input type=\"text\" class=\"form-control current-stock-input\" readonly></td>',
                '<td><input type=\"number\" min=\"1\" name=\"items[' + index + '][quantity]\" class=\"form-control quantity-input\" value=\"1\" required></td>',
                '<td><input type=\"text\" class=\"form-control subtotal-input\" value=\"0.00\" readonly></td>',
                '<td class=\"text-center\"><button type=\"button\" class=\"btn btn-danger btn-sm remove-item-row\">Remove</button></td>',
                '</tr>'
            ].join('');
        }

        function updateGrandTotal() {
            var total = 0;

            itemsBody.querySelectorAll('tr').forEach(function (row) {
                total += parseFloat(row.querySelector('.subtotal-input').value || 0);
            });

            grandTotalInput.value = total.toFixed(2);
        }

        function updateRow(row, syncCostFromDrug) {
            var drugSelect = row.querySelector('.drug-select');
            var costInput = row.querySelector('.cost-input');
            var quantityInput = row.querySelector('.quantity-input');
            var stockInput = row.querySelector('.current-stock-input');
            var subtotalInput = row.querySelector('.subtotal-input');
            var selectedDrug = drugMap[String(drugSelect.value || '')];

            if (selectedDrug) {
                stockInput.value = selectedDrug.stock;

                if (syncCostFromDrug || !costInput.value) {
                    costInput.value = Number(selectedDrug.cost).toFixed(2);
                }
            } else {
                stockInput.value = '';
            }

            var cost = parseFloat(costInput.value || 0);
            var quantity = parseInt(quantityInput.value || 0, 10);
            subtotalInput.value = (cost * quantity).toFixed(2);
            updateGrandTotal();
        }

        function ensureSingleBlankRow(row) {
            row.querySelector('.drug-select').value = '';
            row.querySelector('.cost-input').value = '';
            row.querySelector('.current-stock-input').value = '';
            row.querySelector('.quantity-input').value = '1';
            row.querySelector('.subtotal-input').value = '0.00';
            updateGrandTotal();
        }

        addRowButton.addEventListener('click', function () {
            itemsBody.insertAdjacentHTML('beforeend', createRow(nextIndex));
            nextIndex += 1;
            updateGrandTotal();
        });

        itemsBody.addEventListener('change', function (event) {
            var row = event.target.closest('tr');

            if (!row) {
                return;
            }

            if (event.target.classList.contains('drug-select')) {
                updateRow(row, true);
            }
        });

        itemsBody.addEventListener('input', function (event) {
            var row = event.target.closest('tr');

            if (!row) {
                return;
            }

            if (event.target.classList.contains('cost-input') || event.target.classList.contains('quantity-input')) {
                updateRow(row, false);
            }
        });

        itemsBody.addEventListener('click', function (event) {
            var removeButton = event.target.closest('.remove-item-row');

            if (!removeButton) {
                return;
            }

            var row = removeButton.closest('tr');

            if (itemsBody.querySelectorAll('tr').length === 1) {
                ensureSingleBlankRow(row);
                return;
            }

            row.remove();
            updateGrandTotal();
        });

        itemsBody.querySelectorAll('tr').forEach(function (row) {
            updateRow(row, false);
        });
    });
</script>
