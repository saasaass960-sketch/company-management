<div class="form-group">
    <label for="name">Branch Name</label>

    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $branch->name ?? '') }}"
        required
    >

    @error('name')
        <div class="errors">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="address">Address</label>

    <textarea
        id="address"
        name="address"
        rows="3"
    >{{ old('address', $branch->address ?? '') }}</textarea>

    @error('address')
        <div class="errors">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="phone">Phone</label>

    <input
        type="text"
        id="phone"
        name="phone"
        value="{{ old('phone', $branch->phone ?? '') }}"
    >

    @error('phone')
        <div class="errors">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="email">Email</label>

    <input
        type="email"
        id="email"
        name="email"
        value="{{ old('email', $branch->email ?? '') }}"
    >

    @error('email')
        <div class="errors">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="status">Status</label>

    <select id="status" name="status" required>
        <option value="active"
            @selected(old('status', $branch->status ?? 'active') === 'active')>
            Active
        </option>

        <option value="inactive"
            @selected(old('status', $branch->status ?? 'active') === 'inactive')>
            Inactive
        </option>
    </select>

    @error('status')
        <div class="errors">{{ $message }}</div>
    @enderror
</div>