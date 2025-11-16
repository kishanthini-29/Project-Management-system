@include('admin.admin_header')

<div class="wrapper">
    @include('admin.admin_sidebar')

    <div class="main">
        @include('admin.admin_navbar')

        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-header bg-primary text-white text-center">
                            <h4 class="mb-0">{{ isset($workspace) ? 'Edit Workspace' : 'Create Workspace' }}</h4>
                        </div>
                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <form
                                action="{{ isset($workspace) ? route('workspaces.update', $workspace->id) : route('workspaces.store') }}"
                                method="POST">
                                @csrf
                                @if (isset($workspace))
                                    @method('PUT')
                                @endif

                                <div class="mb-3">
                                    <label for="name" class="form-label fw-bold">Workspace Name</label>
                                    <input type="text" class="form-control" name="name"
                                        placeholder="Enter workspace name"
                                        value="{{ old('name', $workspace->name ?? '') }}" required>
                                </div>

                                <div class="mb-3">
                                    <label for="owner_id" class="form-label fw-bold">Owner</label>
                                    <select name="owner_id" class="form-control" required>
                                        <option value="">Select Owner</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}"
                                                {{ old('owner_id', $workspace->owner_id ?? '') == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-success">
                                        {{ isset($workspace) ? 'Update' : 'Create' }}
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>



</div>
    @include('admin.admin_footer')
@include('admin.admin_script')
