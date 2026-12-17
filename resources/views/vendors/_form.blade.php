<div class="form-row">
    <div class="fg"><label>Vendor / Contact Name *</label><input name="name" maxlength="80" required value="{{ old('name', $v?->name) }}"></div>
    <div class="fg"><label>Company</label><input name="company" maxlength="100" value="{{ old('company', $v?->company) }}"></div>
    <div class="fg"><label>Trade</label>
        <select name="trade">
            <option value="">— Select —</option>
            @foreach (\App\Models\Vendor::TRADES as $t)
                <option @selected(old('trade', $v?->trade) === $t)>{{ $t }}</option>
            @endforeach
        </select></div>
</div>
<div class="form-row" style="margin-top:14px">
    <div class="fg"><label>Phone</label><input name="phone" maxlength="30" value="{{ old('phone', $v?->phone) }}"></div>
    <div class="fg"><label>Email</label><input type="email" name="email" maxlength="100" value="{{ old('email', $v?->email) }}"></div>
    <div class="fg"><label>Agreement Ends</label><input type="date" name="agreement_end" value="{{ old('agreement_end', $v?->agreement_end?->format('Y-m-d')) }}"></div>
</div>
<div class="form-row" style="margin-top:14px">
    <div class="fg"><label>Address</label><input name="address" maxlength="255" value="{{ old('address', $v?->address) }}"></div>
    <div class="fg"><label>Service Agreement Note</label><input name="agreement_note" maxlength="1000" value="{{ old('agreement_note', $v?->agreement_note) }}"></div>
</div>