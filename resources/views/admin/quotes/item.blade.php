<div class="adm-item">
  <div class="adm-field adm-item__title">
    <label>Item <input name="items[{{ $i }}][title]" type="text" maxlength="160" value="{{ $item['title'] ?? '' }}" placeholder="Website design" required /></label>
  </div>
  <div class="adm-field">
    <label>Qty <input name="items[{{ $i }}][qty]" type="number" min="0.01" max="9999" step="any" value="{{ $item['qty'] ?? 1 }}" required data-qty /></label>
  </div>
  <div class="adm-field">
    <label>Rate, ₹ <input name="items[{{ $i }}][rate]" type="number" min="0" step="any" value="{{ $item['rate'] ?? '' }}" required data-rate /></label>
  </div>
  <div class="adm-field adm-item__detail">
    <label>What is included <span class="adm-muted">(optional)</span>
      <textarea name="items[{{ $i }}][detail]" rows="2" maxlength="600">{{ $item['detail'] ?? '' }}</textarea></label>
  </div>
  <div class="adm-item__end">
    <strong data-amount></strong>
    <button type="button" class="adm-link adm-small" data-remove>Remove</button>
  </div>
</div>
