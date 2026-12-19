
<div class="form-group">
    <label for="branch_id">Branch</label>

    <select name="branch_id" id="branch_id" required>
        <option value="">Select Branch</option>

        @foreach ($branches as $branch)
            <option
                value="{{ $branch->id }}"
                @selected(old('branch_id', $department->branch_id ?? '') == $branch->id)
            >
                {{ $branch->name }}
            </option>
        @endforeach
    </select>

    @error('branch_id')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="name">Department Name</label>

    <input
        type="text"
        name="name"
        id="name"
        value="{{ old('name', $department->name ?? '') }}"
        required
    >

    @error('name')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="description">Description</label>

    <textarea
        name="description"
        id="description"
        rows="4"
    >{{ old('description', $department->description ?? '') }}</textarea>

    @error('description')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="status">Status</label>

    <select name="status" id="status" required>
        <option value="active"
            @selected(old('status', $department->status ?? 'active') == 'active')>
            Active
        </option>

        <option value="inactive"
            @selected(old('status', $department->status ?? '') == 'inactive')>
            Inactive
        </option>
    </select>

    @error('status')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<button type="submit" class="btn btn-primary">
    {{ isset($department) ? 'Update Department' : 'Create Department' }}
</button>
