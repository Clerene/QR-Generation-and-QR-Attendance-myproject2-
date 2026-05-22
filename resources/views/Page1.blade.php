<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>

    <link href="{{ asset('styles/page1.css') }}" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container py-5">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-white">User Management</h2>
            <button class="btn add-btn" data-bs-toggle="modal" data-bs-target="#addRegisterModal">+ Add User</button>
        </div>

        <!-- Users Table -->
        <div class="card dark-card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover table-dark mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>QR Code</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($users->isEmpty())
                            <tr>
                                <td class="text-center" colspan="7">No data.</td>
                            </tr>
                        @else
                            @foreach ($users as $data)
                                <tr>
                                    <td>{{ $data->id }}</td>
                                    <td>{{ $data->name }}</td>
                                    <td>{{ $data->email }}</td>
                                    <td>{{ $data->password ? '********' : ''}}</td>
                                    <td>
                                        <img src="{{ asset('storage/qrcodes/user_' . $data->id . '.png') }}" alt="QR Code"
                                            width="80" height="80" class="rounded border">
                                    </td>
                                    <td>{{ $data->created_at ?? ''}}</td>
                                    <td>
                                        <div class="align-btn">
                                            <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal"
                                                data-bs-target="#editUserModal" data-user-id="{{ $data->id }}"
                                                data-user-name="{{ $data->name }}" data-user-email="{{ $data->email }}">
                                                Edit
                                            </button>
                                            <form action="{{ route('user.delete', $data->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this user?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>

                </table>
            </div>
        </div>

        <!-- Add / Register Modal -->
        <div class="modal fade" id="addRegisterModal" tabindex="-1" aria-labelledby="addRegisterLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content dark-card">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addRegisterLabel">Add New User</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <form action="{{ route('user.create') }}" method="POST" class="p-3 register-form">
                        @csrf
                        <div class="mb-3 form-row">
                            <label for="name" class="form-label">Name</label>
                            <input id="name" name="name" type="text" class="form-control dark-input"
                                placeholder="Full name" required>
                        </div>
                        <div class="mb-3 form-row">
                            <label for="email" class="form-label">Email</label>
                            <input id="email" name="email" type="email" class="form-control dark-input"
                                placeholder="example@mail.com" required>
                        </div>
                        <div class="mb-3 form-row">
                            <label for="password" class="form-label">Password</label>
                            <input id="password" name="password" type="password" class="form-control dark-input"
                                placeholder="Password" required minlength="8">
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <button type="button" class="btn btn-secondary btn-outline-custom"
                                data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn add-btn">Add User</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal (reuse form structure) -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserLabel" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content dark-card">
                <div class="modal-header">
                    <h5 class="modal-title" id="editUserLabel">Edit User</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <form action="" method="POST" class="p-3 register-form">
                    @csrf
                    @method('PUT')
                    <div class="mb-3 form-row">
                        <label for="edit_name" class="form-label">Name</label>
                        <input id="edit_name" name="name" type="text" class="form-control dark-input"
                            placeholder="Full name" required>
                    </div>
                    <div class="mb-3 form-row">
                        <label for="edit_email" class="form-label">Email</label>
                        <input id="edit_email" name="email" type="email" class="form-control dark-input"
                            placeholder="example@mail.com" required>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <button type="button" class="btn btn-secondary btn-outline-custom"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn add-btn">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Get the edit modal element
        const editUserModal = document.getElementById('editUserModal');

        // Listen for when the modal is about to be shown
        editUserModal.addEventListener('show.bs.modal', function (event) {
            // Button that triggered the modal
            const button = event.relatedTarget;

            // Get user data from data attributes
            const userId = button.getAttribute('data-user-id');
            const userName = button.getAttribute('data-user-name');
            const userEmail = button.getAttribute('data-user-email');

            // Update the form action URL dynamically
            const form = editUserModal.querySelector('form');
            form.action = `/user/${userId}`; // <-- fixed to match route

            // Populate the form fields
            editUserModal.querySelector('#edit_name').value = userName;
            editUserModal.querySelector('#edit_email').value = userEmail;
        });
    </script>
</body>

</html>