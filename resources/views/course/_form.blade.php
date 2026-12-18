@props(['course' => null])

<form
    action="{{ $course ? route('courses.update', $course) : route('courses.store') }}"
    method="POST"
>
    @csrf

    @if($course)
        @method('PUT')
    @endif

    <x-form-field
        label="Course Name"
        name="name"
        :value="$course?->name"
    />

    <x-form-field
        label="Description"
        name="description"
        type="textarea"
        :value="$course?->description"
    />

    <x-form-field
        label="Duration (Weeks)"
        name="duration"
        type="number"
        :value="$course?->duration"
    />

    <x-form-field
        label="Fee"
        name="fee"
        type="number"
        :value="$course?->fee"
    />

    <div class="mb-5">
        <label for="difficulty" class="mb-2 block text-sm font-medium text-gray-700">
            Difficulty
        </label>

        <select
            name="difficulty"
            id="difficulty"
            class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-200"
        >
            <option value="">Select Difficulty</option>

            @foreach(['Easy', 'Medium', 'Hard'] as $level)
                <option
                    value="{{ $level }}"
                    @selected(old('difficulty', $course?->difficulty) === $level)
                >
                    {{ $level }}
                </option>
            @endforeach
        </select>

        @error('difficulty')
            <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-5">
        <label for="is_active" class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
            <input
                type="checkbox"
                name="is_active"
                id="is_active"
                value="1"
                @checked((bool) old('is_active', $course?->is_active ?? true))
                class="h-4 w-4 rounded border-gray-300 text-gray-900 focus:ring-gray-400"
            >
            Active
        </label>

        @error('is_active')
            <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
        @enderror
    </div>

    <div class="flex flex-wrap items-center gap-3">
        <button type="submit">
            {{ $course ? 'Update Course' : 'Create Course' }}
        </button>

        <a href="{{ route('courses.index') }}"
           class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100">
            Cancel
        </a>
    </div>
</form>