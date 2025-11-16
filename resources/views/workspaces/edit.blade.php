@include('admin.admin_header')

<div class="wrapper">
    @include('admin.admin_sidebar')

    <div class="main">
        @include('admin.admin_navbar')
        <br>
        <div class="container  card p-5">
            <h2>Edit Workspace</h2>


            <form action="{{ route('workspaces.update', $workspace->id) }}" method="POST">
                @csrf

                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Workspace Name</label>
                    <input type="text" class="form-control" id="name" name="name"
                        value="{{ $workspace->name }}" required>
                </div>

                <div class="mb-3">
                    <label for="owner_id" class="form-label">Owner</label>
                    <select name="owner_id" id="owner_id" class="form-select" required>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @if ($workspace->owner_id == $user->id) selected @endif>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('workspaces.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>

    </div>



</div>
    @include('admin.admin_footer')
@include('admin.admin_script')
