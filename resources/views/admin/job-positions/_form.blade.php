
<div class="form-group">
    <label for="title">Job Title</label>

    <input
        type="text"
        name="title"
        id="title"
        value="{{ old('title', $jobPosition->title ?? '') }}"
        required
    >

    @error('title')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="description">Description</label>

    <textarea
        name="description"
        id="description"
        rows="4"
    >{{ old('description', $jobPosition->description ?? '') }}</textarea>

    @error('description')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="basic_salary">Basic Salary</label>

    <input
        type="number"
        name="basic_salary"
        id="basic_salary"
        step="0.01"
        min="0"
        value="{{ old('basic_salary', $jobPosition->basic_salary ?? '') }}"
        required
    >

    @error('basic_salary')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<button type="submit" class="btn btn-primary">
    {{ isset($jobPosition) ? 'Update Job Position' : 'Create Job Position' }}
</button>
