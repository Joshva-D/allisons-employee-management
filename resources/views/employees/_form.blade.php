@php
    $isEdit = isset($employee);
@endphp

<div class="form-grid">
    <div class="form-group">
        <label for="employee-name" class="form-label">Full Name</label>
        <input
            id="employee-name"
            type="text"
            name="name"
            value="{{ old('name', $employee->name ?? '') }}"
            class="form-control"
            placeholder="Enter employee name"
            required
        >
        @error('name')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="employee-email" class="form-label">Email Address</label>
        <input
            id="employee-email"
            type="email"
            name="email"
            value="{{ old('email', $employee->email ?? '') }}"
            class="form-control"
            placeholder="Enter email address"
            required
        >
        @error('email')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="employee-phone" class="form-label">Phone Number</label>
        <input
            id="employee-phone"
            type="text"
            name="phone"
            value="{{ old('phone', $employee->phone ?? '') }}"
            class="form-control"
            placeholder="Enter phone number"
            required
        >
        @error('phone')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="employee-department" class="form-label">Department</label>
        <select id="employee-department" name="department_id" class="form-control" required>
            <option value="">-- Select Department --</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}"
                    {{ (string) old('department_id', $employee->department_id ?? '') === (string) $department->id ? 'selected' : '' }}>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
        @error('department_id')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="employee-age" class="form-label">Age</label>
        <input
            id="employee-age"
            type="number"
            name="age"
            value="{{ old('age', $employee->age ?? '') }}"
            class="form-control"
            placeholder="Enter age"
            min="1"
            max="120"
            required
        >
        @error('age')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="employee-gender" class="form-label">Gender</label>
        <select id="employee-gender" name="gender" class="form-control" required>
            <option value="">-- Select Gender --</option>
            @foreach (['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $value => $label)
                <option value="{{ $value }}"
                    {{ old('gender', $employee->gender ?? '') === $value ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('gender')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group form-group-full">
        <label for="employee-address" class="form-label">Address</label>
        <textarea
            id="employee-address"
            name="address"
            rows="3"
            class="form-control"
            placeholder="Enter residential address"
            required
        >{{ old('address', $employee->address ?? '') }}</textarea>
        @error('address')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group form-group-full">
        <label for="employee-photo" class="form-label">Profile Photo</label>

        @if ($isEdit && $employee->profile_photo)
            <div>
                <img src="{{ asset('storage/' . $employee->profile_photo) }}"
                     alt="{{ $employee->name }}"
                     class="avatar-preview">
            </div>
        @endif

        <input
            id="employee-photo"
            type="file"
            name="profile_photo"
            accept="image/*"
            class="form-control"
        >
        @error('profile_photo')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>
</div>

