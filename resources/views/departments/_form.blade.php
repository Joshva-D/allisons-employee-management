<div class="form-group">
    <label for="department-name" class="form-label">Department Name</label>
    <input
        id="department-name"
        type="text"
        name="name"
        value="{{ old('name', $department->name ?? '') }}"
        class="form-control"
        placeholder="Enter department name"
        required
    >
    @error('name')
        <p class="error-text">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="department-description" class="form-label">Description</label>
    <textarea
        id="department-description"
        name="description"
        rows="4"
        class="form-control"
        placeholder="Enter department description"
    >{{ old('description', $department->description ?? '') }}</textarea>
    @error('description')
        <p class="error-text">{{ $message }}</p>
    @enderror
</div>

