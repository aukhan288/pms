<div class="container mx-auto py-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-semibold">Sprints</h2>
        <button onclick="openAddModal()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-4 rounded">+
            Sprint</button>
    </div>

    <table class="min-w-full w-full table-auto text-sm bg-white rounded-lg " id="sprints-table"></table>
</div>
<!-- assignees Modal -->
 <div id="assignModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-[999999]">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Assign Team Members</h3>
            <button onclick="closeAssignModal()" class="text-gray-500 hover:text-gray-700">✕</button>
        </div>

        <form id="assignForm" method="POST">
            @csrf
            <input type="hidden" id="assign_sprint_id" name="sprint_id">

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Select Team Members</label>
              <select name="assignees[]" id="assignees" multiple class="w-full">
            @foreach (assignees() as $user)
                <option 
                    value="{{ $user->id }}" 
                    data-image="{{ getProfilePic($user) }}">
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
            </div>

            <div class="flex justify-end gap-3 mt-4">
                <button type="button" onclick="closeAssignModal()" class="px-4 py-2 bg-gray-200 rounded">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">
                    Assign
                </button>
            </div>
        </form>
    </div>
<!-- Add/Edit sprint Modal -->
<div id="addModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-[999999]">
    <div class="bg-white rounded-lg p-6 w-full max-w-xl max-h-[90vh] overflow-y-auto scrollbar-hide">

        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold" id="modalTitle">Add New sprint</h3>
            <button onclick="closeAddModal()" class="text-gray-500 hover:text-gray-700">✕</button>
        </div>

        <form id="sprintForm" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="sprint_id" name="id">
            <input type="hidden" id="sprint_id" name="id">



            <div class="grid grid-cols-1 gap-4">
                <div class="grid grid-cols-2 gap-4">
              

                </div>

                <div>
                    <label class="block text-sm font-medium">Customer Name</label>
                    <input type="text" name="customer_name" id="customer_name" class="w-full border rounded px-3 py-2"
                        value="">
                    <div class="text-red-500 text-sm mt-1" id="error_customer_name"></div>
                </div>

                <div class="grid grid-cols-12 gap-4">
                    <div class="col-span-2">
                        <label class="block text-sm font-medium">Door</label>
                        <input type="text" name="door" id="door" class="w-full border rounded px-3 py-2"
                            value="">
                    </div>

                    <div class="col-span-3">
                        <label class="block text-sm font-medium">Postcode</label>
                        <input type="text" name="postcode" id="postcode" class="w-full border rounded px-3 py-2"
                            value="">
                    </div>

                    <div class="col-span-7">
                        <label class="block text-sm font-medium">City</label>
                        <input type="text" name="city" id="city" class="w-full border rounded px-3 py-2"
                            value="">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium">Address</label>
                    <input type="text" name="address" id="address" class="w-full border rounded px-3 py-2"
                        value="">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Phone Number</label>
                        <input type="text" name="phone_number" id="phone_number" class="w-full border rounded px-3 py-2"
                            value="">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">sprint Date</label>
                        <input type="date" name="sprint_date" id="sprint_date"
                            class="w-full border rounded px-3 py-2">
                        <div class="text-red-500 text-sm mt-1" id="error_sprint_date"></div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Time Slot</label>
                        <input type="text" name="time_slot" id="time_slot" class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Notify SMS</label>
                        <input type="checkbox" name="notify_sms" id="notify_sms" class="mt-2">
                        <label class="ml-2 text-sm">Enable</label>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Notify WhatsApp</label>
                        <input type="checkbox" name="notify_whatsapp" id="notify_whatsapp" class="mt-2">
                        <label class="ml-2 text-sm">Enable</label>
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Notify Email</label>
                        <input type="checkbox" name="notify_email" id="notify_email" class="mt-2">
                        <label class="ml-2 text-sm">Enable</label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium">Measures</label>
                    <select name="measures[]" id="measures" multiple class="w-full border rounded px-3 py-2">
                        <option value="measure1">Measure 1</option>
                        <option value="measure2">Measure 2</option>
                        <option value="measure3">Measure 3</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium">Description</label>
                    <textarea name="description" id="description" rows="3"
                        class="w-full border rounded px-3 py-2"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium">Attachments</label>
                    <input type="file" name="attachments[]" id="attachments" multiple
                        class="w-full border rounded px-3 py-2">
                </div>

                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" onclick="closeAddModal()" class="px-4 py-2 bg-gray-200 rounded">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">
                        Save
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // AJAX Submit
    $('#sprintForm').on('submit', function(e){
        e.preventDefault();

        let id = $('#sprint_id').val();
        let url = '';

        let formData = new FormData(this);
        if(id) formData.append('_method', 'PUT');

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res){
                $('#sprintsTable').DataTable().ajax.reload();
                closeAddModal();
                Swal.fire('Success', res.message, 'success');
            },
            error: function(err){
                $('[id^=error_]').text('');
                if(err.status === 422){
                    let errors = err.responseJSON.errors;
                    for(let key in errors){
                        $('#error_'+key).text(errors[key][0]);
                    }
                }
            }
        });
    });
    $('#assignForm').on('submit', function(e){
    e.preventDefault();

    let formData = $(this).serialize();

    $.ajax({
        url: "",
        method: "POST",
        data: formData,
        success: function(res){
            $('#sprints-table').DataTable().ajax.reload(null, false);

            closeAssignModal();

            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: res.message
            });
        },
        error: function(err){
            if(err.status === 422){
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Please select valid team members.'
                });
            }
        }
    });
});
    window.openAddModal = function() {
        clearForm();
        document.getElementById('modalTitle').innerText = 'Add New sprint';

        document.getElementById('addModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');

        initSelect2();
    }
    // Initialize DataTable
    function initsprintsTable() {


        if ($.fn.DataTable.isDataTable('#sprints-table')) return;

        $('#sprints-table').DataTable({
            processing: true,
            serverSide: true,
            ajax:'',
            columns: [{
                    title: '#',
                    data: 'id',
                    name: 'id'
                },
                {
                    title: 'sprint Type',
                    data: 'sprint_type',
                    name: 'sprint_type'
                },
                {
                    title: 'sprint Date',
                    data: 'sprint_date',
                    name: 'sprint_date'
                },
                {
                    title: 'Slot',
                    data: 'time_slot',
                    name: 'time_slot'
                },
                {
                    title: 'Booked By',
                    render: function(data, type, row) {
                        return `
            <div class="flex items-center ">
                <img src="${row?.booked_by?.profile_pic}" 
                     title="${row?.booked_by?.name}" 
                     class="w-6 h-6 rounded-full mr-2">
                <span>${row?.booked_by?.name || 'N/A'}</span>
            </div>
        `;
                    }
                },
      {
    title: 'Assignees',
    data: null,
    orderable: false,
    searchable: false,
    render: function(data, type, row) {

        let assignees = '<div class="flex items-center space-x-1">';
  assignees += `
            <button 
                onclick="openAssignModal(${row.id})"
                class="w-6 h-6 flex items-center justify-center 
                       rounded-full bg-gray-200 hover:bg-gray-300 
                       text-xs font-bold"
                title="Add Assignee"
            >
                +
            </button>
        `;
        if (row?.assignees?.length) {
            row.assignees.forEach(assignee => {
                assignees += `
                    <img 
                        src="${assignee.profile_pic || ''}" 
                        title="${assignee.name || ''}" 
                        class="w-6 h-6 rounded-full border border-white"
                    />
                `;
            });
        }

 
      

        assignees += '</div>';

        return assignees;
    }
}
,

                {
                    title: 'Status',
                    data: 'status',
                    render: function(data, type, row) {
                    
                    }
                },
                {
                    title: 'Actions',
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        return `
                            <div class="flex items-center gap-2 text-gray-500">
                            <button title="Edit sprint" onclick="editsprint(${row.id})">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                    <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                                </svg>
                            </button> |
                            <button title="Delete sprint" onclick="deletesprint(${row.id})">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2h1v10a2 2 0 002 2h6a2 2 0 002-2V6h1a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zm2 4a1 1 0 012 0v8a1 1 0 11-2 0V6zm-4 0a1 1 0 012 0v8a1 1 0 11-2 0V6z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            </div>
                        `;
                    }
                }

            ],
            order: [
                [0, 'desc']
            ], // default ordering by ID
            autoWidth: true,
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
        });
    }

    // Slight delay to ensure DOM is ready (especially if inside a tab)
    setTimeout(initsprintsTable, 300);

});

function clearForm() {
    $('#sprintForm')[0].reset();
    $('#sprint_id').val('');
    $('#related-item-wrapper').addClass('hidden');
    $('#measures').val(null).trigger('change');
}

function initSelect2() {
    $('#measures').select2({
        placeholder: "Select measures",
        width: '100%',
        dropdownParent: $('#addModal')
    });
 
}

// Edit
function editsprint(id){
    $.get(`/sprints/${id}/edit`, function(res){
        $('#modalTitle').text('Edit sprint');
        $('#sprintForm').attr('action', `/sprints/${id}`);
        $('#sprint_id').val(res.id);

        $('#sprint_type').val(res.sprint_type);
        $('#related_to').val(res.related_to);
        $('#related_id').val(res.related_id);
        $('#customer_name').val(res.customer_name);
        $('#address').val(res.address);
        $('#phone_number').val(res.phone_number);
        $('#sprint_date').val(res.sprint_date);
        $('#time_slot').val(res.time_slot);
        $('#notify_sms').prop('checked', res.notify_sms);
        $('#notify_whatsapp').prop('checked', res.notify_whatsapp);
        $('#notify_email').prop('checked', res.notify_email);
        $('#description').val(res.description);

        let measures = JSON.parse(res.measures ?? "[]");
        $('#measures').val(measures).trigger('change');

        document.getElementById('addModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');

        initSelect2();
    });
}

function deletesprint(id) {
    Swal.fire({
            title: "Are you sure?",
            text: "Once deleted, you will not be able to recover this sprint!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
        .then((willDelete) => {
            if (willDelete) {
                $.ajax({

                    url: `/sprints/delete/${id}`,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        $('#sprints-table').DataTable().ajax.reload();
                        Swal.fire({
                            title: "sprint deleted successfully!",
                            icon: "success"
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: "An error occurred while deleting the sprint.",
                            icon: "error"
                        });
                    }
                });
            }
        });
}

openAssignModal = function(sprintId) {
    // Implement the logic to open the assign modal and load team members
    assignModal = document.getElementById('assignModal');
    assignModal.classList.remove('hidden');
    document.getElementById('assign_sprint_id').value = sprintId;
    document.body.classList.add('overflow-hidden');
    $('#assignees').select2({
        placeholder: "Select team members",
        width: '100%',
        dropdownParent: assignModal
    });
    
}

closeAssignModal = function() {
    document.getElementById('assignModal').classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}
 
</script>
@endpush