<div class="mb-3">
    <label class="form-label">Rice Name</label>
    <input type="text" name="name"
           value="{{ old('name', $rice->name ?? '') }}"
           class="form-control" required>
</div>
<div class="mb-3">
    <label class="form-label">Price per kg (₱)</label>
    <input type="number" step="0.01" name="price_per_kg"
           value="{{ old('price_per_kg', $rice->price_per_kg ?? '') }}"
           class="form-control" required>
</div>
<div class="mb-3">
    <label class="form-label">Stock (kg)</label>
    <input type="number" step="0.01" name="stock_qty"
           value="{{ old('stock_qty', $rice->stock_qty ?? '') }}"
           class="form-control" required>
</div>
<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="3">{{ old('description', $rice->description ?? '') }}</textarea>
</div>