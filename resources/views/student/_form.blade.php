@props(['student' => null])

<form
    action="{{ $student ? route('students.update', $student) : route('students.store') }}"
    method="POST"
>
    @csrf

    @if($student)
        @method('PUT')
    @endif

    <x-form-field
        label="Name"
        name="name"
        :value="$student?->name"
    />

    <x-form-field
        label="Email"
        name="email"
        type="email"
        :value="$student?->email"
    />

    <x-form-field
        label="Phone"
        name="phone"
        :value="$student?->phone"
    />

    <x-form-field
        label="Address"
        name="address"
        type="textarea"
        :value="$student?->address"
    />

    <x-form-field
        label="Date of Birth"
        name="date_of_birth"
        type="date"
        :value="$student?->date_of_birth?->format('Y-m-d')"
    />

    <div class="flex flex-wrap items-center gap-3">
        <button type="submit">
            {{ $student ? 'Update Student' : 'Create Student' }}
        </button>

        <a href="{{ route('students.index') }}"
           class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100">
            Cancel
        </a>
    </div>
</form>