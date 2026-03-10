@extends('layouts.app')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <h2 class="text-xl font-semibold text-gray-800">
        Users
    </h2>

    <!-- Add User Button -->
    <button
        class="px-6 py-1 rounded-md bg-blue-600 text-white font-medium hover:bg-blue-700 transition flex items-center gap-2"
        onclick="openAddModal()"
    >
        <span class="text-lg">+</span>
        Add
    </button>
</div>

<div class="space-y-6">
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white pt-4">
        <div class="max-w-full overflow-x-auto px-3">
            <table id="usersTable" class="min-w-full w-full table-auto text-sm"></table>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div id="userModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-lg w-96 p-6 relative">
        <h3 class="text-lg font-semibold mb-4">Add User</h3>
        <form id="userForm">
            @csrf

            <div class="mb-3">
                <label class="block text-sm font-medium">Name</label>
                <input type="text" id="name" class="w-full border border-gray-300 rounded px-2 py-1" required>
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium">Email</label>
                <input type="email" id="email" class="w-full border border-gray-300 rounded px-2 py-1" required>
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium">Mobile</label>
                <input type="text" id="mobile" class="w-full border border-gray-300 rounded px-2 py-1">
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium">Password</label>
                <input type="password" id="password" class="w-full border border-gray-300 rounded px-2 py-1" required>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()" class="px-4 py-1 bg-gray-300 rounded">Cancel</button>
                <button type="submit" class="px-4 py-1 bg-blue-600 text-white rounded">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const table = $('#usersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('users.data') }}",
        columns: [
            { title: '#', data: 'id', orderable: false, searchable: false, render: id => `<input type="checkbox" value="${id}" class="rounded border-gray-300">` },
            { title: 'Profile', data: 'profile', orderable: false, searchable: false, render: data => `<img src="${data ? data : '/images/default-avatar.png'}" class="w-10 h-10 rounded-full object-cover border border-gray-200">` },
            { title: 'Name', data: 'name', render: (data,row) => `
                <div class="flex flex-col gap-1">
                    <span class="font-medium text-gray-800">${data}</span>
                    <div class="text-xs flex gap-2">
                        <button onclick="editUser(${row.id})" class="text-indigo-600">Edit</button>
                        <button onclick="deleteUser(${row.id})" class="text-red-600">Delete</button>
                    </div>
                </div>
            `},
            { title: 'Roles', data: 'roles', render: data => {
                if (!data) return '';
                const badges = data.split(',').map(role => `<span class="px-2 py-0.5 rounded-full text-xs font-medium bg-gray-200 text-gray-800">${role.trim()}</span>`);
                return `<div class="flex flex-wrap gap-1">${badges.join('')}</div>`;
            }},
            { title: 'Email', data: 'email' },
            { title: 'Mobile', data: 'mobile' },
            { title: 'Status', data: 'active', orderable: false, searchable: false, render: function(data,row) {
                const isActive = data === 'active' || data === 1 || data === true;
                return `
                    <div class="flex items-center gap-2">
                        <label class="relative inline-flex items-center cursor-pointer w-10 h-5">
                            <input type="checkbox" class="sr-only peer" ${isActive ? 'checked' : ''} onchange="updateUserStatus(${row.id}, this.checked ? 'active' : 'inactive')">
                            <span class="block w-10 h-5 bg-gray-300 rounded-full peer-checked:bg-green-500 transition-colors"></span>
                            <span class="absolute left-0 top-0.5 w-4 h-4 bg-white border border-gray-300 rounded-full transition-transform duration-200 ease-in-out peer-checked:translate-x-5"></span>
                        </label>
                        <span class="text-xs font-medium">${isActive ? 'Active' : 'Inactive'}</span>
                    </div>
                `;
            }}
        ]
    });

    // Update status
    window.updateUserStatus = function(userId, status){
        fetch(`/users/${userId}/status`, {
            method: 'POST',
            headers: {'Content-Type':'application/json','X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify({status})
        })
        .then(res => res.ok ? Swal.fire('Success','Status updated','success') : Swal.fire('Error','Something went wrong','error'))
        .then(() => table.ajax.reload(null,false));
    };

    // Delete user
    window.deleteUser = function(userId){
        Swal.fire({
            title: 'Are you sure?',
            text: "This will delete the user!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#aaa',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if(result.isConfirmed){
                fetch(`/users/${userId}`, {
                    method: 'DELETE',
                    headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                })
                .then(res => res.ok ? Swal.fire('Deleted','User deleted','success') : Swal.fire('Error','Something went wrong','error'))
                .then(() => table.ajax.reload(null,false));
            }
        });
    };

    // Add User modal functions
    window.openAddModal = function(){
        document.getElementById('userForm').reset();
        document.getElementById('userModal').classList.remove('hidden');
    };

    window.closeModal = function(){
        document.getElementById('userModal').classList.add('hidden');
    };

    // Handle add form submit
   document.getElementById('userForm').addEventListener('submit', function(e){
    e.preventDefault();

    // Get form values
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const mobile = document.getElementById('mobile').value;
    const password = document.getElementById('password').value;

    // Show confirmation
    Swal.fire({
        title: 'Are you sure?',
        text: "Do you want to add this user?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, add',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if(result.isConfirmed){
            // Submit via fetch
            fetch(`/users`, {
                method: 'POST',
                headers: {
                    'Content-Type':'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({name, email, mobile, password})
            })
            .then(res => res.ok 
                ? Swal.fire('Success','User added','success') 
                : Swal.fire('Error','Something went wrong','error'))
            .then(() => {
                table.ajax.reload(null,false);
                closeModal();
            });
        }
    });
});


});
</script>
@endpush
