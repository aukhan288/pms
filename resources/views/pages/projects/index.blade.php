@extends('layouts.app')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <h2 class="text-xl font-semibold text-gray-800">
        projects
    </h2>

    <button
        class="px-6 py-1 rounded-md bg-blue-600 text-white font-medium hover:bg-blue-700 transition flex items-center gap-2"
        onclick="openAddModal()">
        <span class="text-lg">+</span>
        Add
    </button>

</div>


<div class="space-y-6">

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white pt-4">
        <div class="max-w-full overflow-x-auto px-3">
            <table id="projectsTable" class="min-w-full w-full table-auto text-sm">
            </table>
        </div>
    </div>

</div>


<!-- Add/Edit project Modal -->
<div id="addModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-[999999]">
    <div class="bg-white rounded-lg p-6 w-full max-w-xl max-h-[90vh] overflow-y-auto scrollbar-hide">

        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold" id="modalTitle">Add New project</h3>
            <button onclick="closeAddModal()" class="text-gray-500 hover:text-gray-700">✕</button>
        </div>

        <form id="projectForm" method="POST">
            @csrf
            <input type="hidden" name="id" id="project_id">

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" name="name" id="name"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 px-3 py-2">
                <div class="text-red-500 text-sm mt-1" id="error_name"></div>
            </div>

            <!-- Start & End Date -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
                    <input type="date" name="start_date" id="start_date"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 px-3 py-2">
                </div>
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
                    <input type="date" name="end_date" id="end_date"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 px-3 py-2">
                </div>
            </div>

            <!-- Budget -->
            <div>
                <label for="budget" class="block text-sm font-medium text-gray-700">Budget</label>
                <input type="number" name="budget" id="budget"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 px-3 py-2">
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" id="description" rows="4"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 px-3 py-2"></textarea>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeAddModal()"
                    class="px-4 py-2 rounded-md bg-gray-200 hover:bg-gray-300 focus:outline-none focus:ring focus:ring-gray-300">
                    Cancel
                </button>
                <button type="submit" id="saveBtn"
                    class="px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring focus:ring-blue-300">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>


@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {

    // open modal
    window.openAddModal = function() {
        clearForm();
        document.getElementById('modalTitle').innerText = 'Add New project';
        document.getElementById('projectForm').action = "{{ route('projects.store') }}";
        document.getElementById('addModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    // close modal
    window.closeAddModal = function() {
        document.getElementById('addModal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // DataTable init
    $('#projectsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('projects.data') }}",
        columns: [{
                title: '#',
                data: 'id',
                orderable: false,
                searchable: false,
                render: function(id) {
                    return `<input type="checkbox" value="${id}" class="rounded border-gray-300">`;
                }
            },
            {
                title: 'Name',
                data: '',
                render: function(data, type, row) {
                    // Generate route dynamically using a base URL
                    let viewUrl = `/projects/${row.id}`; // or use a JS variable for base route

                    return `
            <div class="flex flex-col gap-1">
                <a href="${viewUrl}" class="font-medium text-gray-800">
                    ${row.title ? `${row.title} ${row.name}` : row.name}
                </a>
                <div class="text-xs flex gap-2">
                    <button onclick="editproject(${row.id})" class="text-indigo-600">Edit</button>
                    <button onclick="deleteproject(${row.id})" class="text-red-600">Delete</button>
                </div>
            </div>
        `;
                }
            },
            {
                title: 'Start Date',
                data: 'start_date',
                render: function(data) {
                  return data 
                  ? new Date(data + 'T00:00:00').toLocaleDateString('en-US', {
                      month: 'short',
                      day: '2-digit',
                      year: 'numeric'
                    })
                  : '';
                }
            },
            {
                title: 'End Date',
                data: 'end_date',
                render: function(data) {
                    return data ? new Date(data).toLocaleDateString('en-US', {
                        month: 'short',
                        day: 'numeric',
                        year: 'numeric'
                    }) : '';
                }
            },
            {
                title: 'Budget',
                data: 'budget'
            },
        ]
    });

    // AJAX Submit
    $('#projectForm').on('submit', function(e) {
        e.preventDefault();

        let id = $('#project_id').val();
        let url = id ? `/projects/${id}` : "{{ route('projects.store') }}";

        let formData = new FormData(this);
        if (id) formData.append('_method', 'PUT');

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                $('#projectsTable').DataTable().ajax.reload();
                closeAddModal();
                Swal.fire('Success', res.message, 'success');
            },
            error: function(err) {
                clearErrors();
                if (err.status === 422) {
                    let errors = err.responseJSON.errors;
                    for (let key in errors) {
                        $('#error_' + key).text(errors[key][0]);
                    }
                } else {
                    Swal.fire('Error', 'Something went wrong', 'error');
                }
            }
        });
    });


});

// Clear errors
function clearErrors() {
    $('[id^=error_]').text('');
}

// Clear form
function clearForm() {
    $('#projectForm')[0].reset();
    $('#project_id').val('');
    clearErrors();
}

// Edit
function editproject(id) {
    $.get(`/projects/${id}/edit`, function(res) {
        $('#modalTitle').text('Edit project');
        $('#projectForm').attr('action', `/projects/${id}`);
        $('#project_id').val(res.id);
        $('#name').val(res.name);
        $('#description').val(res.description);
        $('#start_date').val(res.start_date);
        $('#end_date').val(res.end_date);
        $('#budget').val(res.budget);

        document.getElementById('addModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');

     
    });
}

// Delete
function deleteproject(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This project will be deleted permanently!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/projects/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(() => {
                    $('#projectsTable').DataTable().ajax.reload();
                    Swal.fire('Deleted!', 'project has been deleted.', 'success')
                })
                .catch(() => {
                    Swal.fire('Error!', 'Something went wrong.', 'error')
                });
        }
    })
}

function updateprojectStatus(id, status) {

    fetch(`/projects/${id}/update-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                project_status: status
            })
        })
        .then(res => res.json())
        .then(res => {

            if (res.success) {

                // Update dropdown color dynamically
                const select = document.getElementById(`status-select-${id}`);
                if (select && projectStatuses[status]) {
                    const s = projectStatuses[status];
                    select.style.color = s.color;
                    select.style.backgroundColor = s.bg;
                    select.style.borderColor = s.bg;
                }

                Swal.fire('Updated', res.message, 'success');

            } else {
                Swal.fire('Error', 'Status update failed', 'error');
            }

        })
        .catch(() => {
            Swal.fire('Error', 'Something went wrong', 'error');
        });
}
</script>
@endpush