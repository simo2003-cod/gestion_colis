@php
    /** @var \App\Models\Parcel|null $parcel */
    $p = $parcel;
@endphp

<div class="row g-4">
    <div class="col-md-6">
        <div class="form-floating">
            <select name="client_id" id="client_id" class="form-select @error('client_id') is-invalid @enderror">
                <option value="">No linked client</option>
                @foreach ($clients as $c)
                    <option value="{{ $c->id }}" @selected(old('client_id', $p?->client_id) == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            <label for="client_id">Linked client</label>
        </div>
        @error('client_id')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
        <div class="cc-field-hint">Optional — associate this shipment with a business account.</div>
    </div>
    <div class="col-md-6">
        <div class="form-floating">
            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(old('status', $p?->status ?? 'pending') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <label for="status">Parcel status</label>
        </div>
        @error('status')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="cc-card mt-4">
    <div class="card-header d-flex align-items-center gap-2">
        <span class="rounded-2 d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning-emphasis" style="width:36px;height:36px;">
            <i class="fa-solid fa-paper-plane"></i>
        </span>
        <span>Sender information</span>
    </div>
    <div class="card-body row g-4">
        <div class="col-md-6">
            <div class="form-floating">
                <input type="text" name="sender_name" id="sender_name" class="form-control @error('sender_name') is-invalid @enderror"
                       value="{{ old('sender_name', $p?->sender_name) }}" placeholder=" " required>
                <label for="sender_name">Full name</label>
            </div>
            @error('sender_name')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <div class="form-floating">
                <input type="email" name="sender_email" id="sender_email" class="form-control @error('sender_email') is-invalid @enderror"
                       value="{{ old('sender_email', $p?->sender_email) }}" placeholder=" " required>
                <label for="sender_email">Email</label>
            </div>
            @error('sender_email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <div class="form-floating">
                <input type="text" name="sender_phone" id="sender_phone" class="form-control @error('sender_phone') is-invalid @enderror"
                       value="{{ old('sender_phone', $p?->sender_phone) }}" placeholder=" " required>
                <label for="sender_phone">Phone</label>
            </div>
            @error('sender_phone')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <div class="form-floating">
                <input type="text" name="sender_city" id="sender_city" class="form-control @error('sender_city') is-invalid @enderror"
                       value="{{ old('sender_city', $p?->sender_city) }}" placeholder=" " required>
                <label for="sender_city">City</label>
            </div>
            @error('sender_city')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-12">
            <div class="form-floating">
                <input type="text" name="sender_address" id="sender_address" class="form-control @error('sender_address') is-invalid @enderror"
                       value="{{ old('sender_address', $p?->sender_address) }}" placeholder=" " required>
                <label for="sender_address">Street address</label>
            </div>
            @error('sender_address')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="cc-card mt-4">
    <div class="card-header d-flex align-items-center gap-2">
        <span class="rounded-2 d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning-emphasis" style="width:36px;height:36px;">
            <i class="fa-solid fa-house-chimney-user"></i>
        </span>
        <span>Receiver information</span>
    </div>
    <div class="card-body row g-4">
        <div class="col-md-6">
            <div class="form-floating">
                <input type="text" name="receiver_name" id="receiver_name" class="form-control @error('receiver_name') is-invalid @enderror"
                       value="{{ old('receiver_name', $p?->receiver_name) }}" placeholder=" " required>
                <label for="receiver_name">Full name</label>
            </div>
            @error('receiver_name')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <div class="form-floating">
                <input type="email" name="receiver_email" id="receiver_email" class="form-control @error('receiver_email') is-invalid @enderror"
                       value="{{ old('receiver_email', $p?->receiver_email) }}" placeholder=" " required>
                <label for="receiver_email">Email</label>
            </div>
            @error('receiver_email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <div class="form-floating">
                <input type="text" name="receiver_phone" id="receiver_phone" class="form-control @error('receiver_phone') is-invalid @enderror"
                       value="{{ old('receiver_phone', $p?->receiver_phone) }}" placeholder=" " required>
                <label for="receiver_phone">Phone</label>
            </div>
            @error('receiver_phone')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <div class="form-floating">
                <input type="text" name="receiver_city" id="receiver_city" class="form-control @error('receiver_city') is-invalid @enderror"
                       value="{{ old('receiver_city', $p?->receiver_city) }}" placeholder=" " required>
                <label for="receiver_city">City</label>
            </div>
            @error('receiver_city')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-12">
            <div class="form-floating">
                <input type="text" name="receiver_address" id="receiver_address" class="form-control @error('receiver_address') is-invalid @enderror"
                       value="{{ old('receiver_address', $p?->receiver_address) }}" placeholder=" " required>
                <label for="receiver_address">Street address</label>
            </div>
            @error('receiver_address')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="cc-card mt-4">
    <div class="card-header d-flex align-items-center gap-2">
        <span class="rounded-2 d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning-emphasis" style="width:36px;height:36px;">
            <i class="fa-solid fa-box"></i>
        </span>
        <span>Parcel information</span>
    </div>
    <div class="card-body row g-4">
        <div class="col-md-4">
            <div class="form-floating">
                <input type="number" step="0.01" min="0.01" name="weight_kg" id="weight_kg" class="form-control @error('weight_kg') is-invalid @enderror"
                       value="{{ old('weight_kg', $p?->weight_kg) }}" placeholder=" " required>
                <label for="weight_kg">Weight (kg)</label>
            </div>
            @error('weight_kg')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4">
            <div class="form-floating">
                <input type="text" name="dimensions" id="dimensions" class="form-control @error('dimensions') is-invalid @enderror"
                       value="{{ old('dimensions', $p?->dimensions) }}" placeholder=" ">
                <label for="dimensions">Dimensions</label>
            </div>
            @error('dimensions')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            <div class="cc-field-hint">Example: 32 × 24 × 12 cm</div>
        </div>
        <div class="col-md-4">
            <div class="form-floating">
                <select name="service_type" id="service_type" class="form-select @error('service_type') is-invalid @enderror" required>
                    @foreach (['standard' => 'Standard', 'express' => 'Express', 'economy' => 'Economy'] as $val => $lab)
                        <option value="{{ $val }}" @selected(old('service_type', $p?->service_type ?? 'standard') === $val)>{{ $lab }}</option>
                    @endforeach
                </select>
                <label for="service_type">Service type</label>
            </div>
            @error('service_type')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-12">
            <div class="form-floating">
                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                          style="min-height: 110px;" placeholder=" ">{{ old('description', $p?->description) }}</textarea>
                <label for="description">Description</label>
            </div>
            @error('description')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-12">
            <div class="form-floating">
                <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror"
                          style="min-height: 88px;" placeholder=" ">{{ old('notes', $p?->notes) }}</textarea>
                <label for="notes">Internal notes</label>
            </div>
            @error('notes')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
