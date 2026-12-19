
<div class="form-group">
    <label for="employee_number">Employee Number</label>
    <input
        type="text"
        name="employee_number"
        id="employee_number"
        value="{{ old('employee_number', $employee->employee_number ?? '') }}"
        required
    >
    @error('employee_number')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="first_name">First Name</label>
    <input
        type="text"
        name="first_name"
        id="first_name"
        value="{{ old('first_name', $employee->first_name ?? '') }}"
        required
    >
    @error('first_name')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="last_name">Last Name</label>
    <input
        type="text"
        name="last_name"
        id="last_name"
        value="{{ old('last_name', $employee->last_name ?? '') }}"
        required
    >
    @error('last_name')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="email">Email</label>
    <input
        type="email"
        name="email"
        id="email"
        value="{{ old('email', $employee->email ?? '') }}"
        required
    >
    @error('email')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="phone">Phone</label>
    <input
        type="text"
        name="phone"
        id="phone"
        value="{{ old('phone', $employee->phone ?? '') }}"
    >
    @error('phone')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="address">Address</label>
    <input
        type="text"
        name="address"
        id="address"
        value="{{ old('address', $employee->address ?? '') }}"
    >
    @error('address')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="date_of_birth">Date of Birth</label>
    <input
        type="date"
        name="date_of_birth"
        id="date_of_birth"
        value="{{ old('date_of_birth', isset($employee) && $employee->date_of_birth ? $employee->date_of_birth->format('Y-m-d') : '') }}"
    >
    @error('date_of_birth')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="gender">Gender</label>
    <select name="gender" id="gender">
        <option value="">Select Gender</option>
        <option value="male" @selected(old('gender', $employee->gender ?? '') == 'male')>
            Male
        </option>
        <option value="female" @selected(old('gender', $employee->gender ?? '') == 'female')>
            Female
        </option>
    </select>
    @error('gender')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="department_id">Department</label>
    <select name="department_id" id="department_id" required>
        <option value="">Select Department</option>

        @foreach ($departments as $department)
            <option
                value="{{ $department->id }}"
                @selected(old('department_id', $employee->department_id ?? '') == $department->id)
            >
                {{ $department->name }} - {{ $department->branch->name }}
            </option>
        @endforeach
    </select>
    @error('department_id')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="job_id">Job Position</label>
    <select name="job_id" id="job_id" required>
        <option value="">Select Job Position</option>

        @foreach ($jobs as $job)
            <option
                value="{{ $job->id }}"
                @selected(old('job_id', $employee->job_id ?? '') == $job->id)
            >
                {{ $job->title }} - {{ number_format($job->basic_salary, 2) }}
            </option>
        @endforeach
    </select>
    @error('job_id')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="hire_date">Hire Date</label>
    <input
        type="date"
        name="hire_date"
        id="hire_date"
        value="{{ old('hire_date', isset($employee) && $employee->hire_date ? $employee->hire_date->format('Y-m-d') : '') }}"
        required
    >
    @error('hire_date')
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
        value="{{ old('basic_salary', $employee->basic_salary ?? '') }}"
        required
    >
    @error('basic_salary')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="profile_image">Profile Image</label>
    <input
        type="file"
        name="profile_image"
        id="profile_image"
        accept=".jpg,.jpeg,.png,.webp"
    >
    @error('profile_image')
        <small class="error">{{ $message }}</small>
    @enderror

    @if (isset($employee) && $employee->profile_image)
        <p>Current image:</p>
        <img
            src="{{ asset('storage/' . $employee->profile_image) }}"
            alt="Employee"
            width="100"
        >
    @endif
</div>

<div class="form-group">
    <label for="status">Status</label>
    <select name="status" id="status" required>
        <option value="active"
            @selected(old('status', $employee->status ?? 'active') == 'active')>
            Active
        </option>

        <option value="inactive"
            @selected(old('status', $employee->status ?? '') == 'inactive')>
            Inactive
        </option>
    </select>
    @error('status')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<button type="submit" class="btn btn-primary">
    {{ isset($employee) ? 'Update Employee' : 'Create Employee' }}
</button>
