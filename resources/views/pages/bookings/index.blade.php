@extends('layouts.app')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <h2 class="text-xl font-semibold text-gray-800">
        Bookings
    </h2>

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
            <table id="bookingsTable" class="min-w-full w-full table-auto text-sm"></table>
        </div>
    </div>
</div>

<!-- Add/Edit Booking Modal -->
<div id="addModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-[999999]">
    <div class="bg-white rounded-lg p-6 w-full max-w-xl max-h-[90vh] overflow-y-auto scrollbar-hide">

        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold" id="modalTitle">Add New Booking</h3>
            <button onclick="closeAddModal()" class="text-gray-500 hover:text-gray-700">✕</button>
        </div>

        <form id="bookingForm" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="booking_id" name="id">

            <div class="grid grid-cols-1 gap-4">
  <div class="grid grid-cols-2 gap-4">
            <div>
    <label class="block text-sm font-medium">Booking Type</label>

    <select name="booking_type" id="booking_type" class="w-full border rounded px-3 py-2">
        <option value="">Select Booking Type</option>

        @foreach(getBookingTypes() as $key => $value)
            <option value="{{ $key }}">{{ $value }}</option>
        @endforeach
    </select>

    <div class="text-red-500 text-sm mt-1" id="error_booking_type"></div>
</div>
<div>
                        <label class="block text-sm font-medium">Related To</label>
                        <select name="related_to" id="related_to" class="w-full border rounded px-3 py-2">
                            <option value="">Select</option>
                            <option value="lead">Lead</option>
                            <option value="customer">Customer</option>
                            <option value="project">Project</option>
                        </select>
                        <div class="text-red-500 text-sm mt-1" id="error_related_to"></div>
                    </div>
</div>


                <div class="grid grid-cols-1 gap-4">
                    

               <div id="related-item-wrapper" class="hidden">
    <label class="block text-sm font-medium" id="related-item-label">
        Select
    </label>

    <select name="related_id" id="related_id"
            class="w-full border rounded px-3 py-2">
        <option value="">Select</option>
    </select>

    <div class="text-red-500 text-sm mt-1" id="error_related_id"></div>
</div>

                </div>

                <div>
                    <label class="block text-sm font-medium">Customer Name</label>
                    <input type="text" name="customer_name" id="customer_name" class="w-full border rounded px-3 py-2">
                    <div class="text-red-500 text-sm mt-1" id="error_customer_name"></div>
                </div>

                <div class="grid grid-cols-12 gap-4">
                    <div class="col-span-2">
                        <label class="block text-sm font-medium">Door</label>
                        <input type="text" name="door" id="door" class="w-full border rounded px-3 py-2">
                    </div>

                    <div class="col-span-3">
                        <label class="block text-sm font-medium">Postcode</label>
                        <input type="text" name="postcode" id="postcode" class="w-full border rounded px-3 py-2">
                    </div>

                    <div class="col-span-7">
                        <label class="block text-sm font-medium">City</label>
                        <input type="text" name="city" id="city" class="w-full border rounded px-3 py-2">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium">Address</label>
                    <input type="text" name="address" id="address" class="w-full border rounded px-3 py-2">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Phone Number</label>
                        <input type="text" name="phone_number" id="phone_number" class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Booking Date</label>
                        <input type="date" name="booking_date" id="booking_date" class="w-full border rounded px-3 py-2">
                        <div class="text-red-500 text-sm mt-1" id="error_booking_date"></div>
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
                    <textarea name="description" id="description" rows="3" class="w-full border rounded px-3 py-2"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium">Attachments</label>
                    <input type="file" name="attachments[]" id="attachments" multiple class="w-full border rounded px-3 py-2">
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

<!-- assignees Modal -->
 <div id="assignModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-[999999]">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Assign Team Members</h3>
            <button onclick="closeAssignModal()" class="text-gray-500 hover:text-gray-700">✕</button>
        </div>

        <form id="assignForm" method="POST">
            @csrf
            <input type="hidden" id="assign_booking_id" name="booking_id">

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
@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // open modal
    window.openAddModal = function () {
        clearForm();
        document.getElementById('modalTitle').innerText = 'Add New Booking';
        document.getElementById('bookingForm').action = "{{ route('bookings.store') }}";
        document.getElementById('addModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');

        initSelect2();
    }

    // close modal
    window.closeAddModal = function () {
        document.getElementById('addModal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // DataTable init
    $('#bookingsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('bookings.data') }}",
        columns: [
            { title:'#', data:'id', orderable:false, searchable:false, render: function(id){
                return `<input type="checkbox" value="${id}" class="rounded border-gray-300">`;
            }},
       {
            title: 'Customer',
            data: null, // use null to access the whole row in render
            render: function(row) {
                const customer = row?.customer_name ?? 'N/A'; // safe fallback
                const id = row?.id;

                return `
                    <span>${customer}</span>
                    <div class="flex gap-2 mt-1" need hide just show when hover on this row>
                        <button onclick="editBooking(${id})" class="text-indigo-600 hover:underline">Edit</button>
                        <button onclick="deleteBooking(${id})" class="text-red-600 hover:underline">Delete</button>
                    </div>
                `;
            }
        },

            { title:'Booking Type', data:'booking_type' },
    
{
    title: 'Status',
    data: 'status',
    render: function (data, type, row) {
        const statuses = @json(getBookingStatuses());
        const current = statuses[row.status];

        let options = '';
        Object.keys(statuses).forEach(key => {
            options += `
                <option value="${key}" ${key == row.status ? 'selected' : ''}>
                    ${statuses[key].label}
                </option>`;
        });

        return `
            <select 
                class="text-sm rounded-md px-2 py-1 border ${current.class}"
                onchange="confirmUpdateStatus(${row.id}, this)"
            >
                ${options}
            </select>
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



            { title:'Date', data:'booking_date' },
            { title:'Time', data:'time_slot' },
        ],
        
    });

    // AJAX Submit
    $('#bookingForm').on('submit', function(e){
        e.preventDefault();

        let id = $('#booking_id').val();
        let url = id ? `/bookings/${id}` : "{{ route('bookings.store') }}";

        let formData = new FormData(this);
        if(id) formData.append('_method', 'PUT');

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res){
                $('#bookingsTable').DataTable().ajax.reload();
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

    // Related To change event
    $('#related_to').on('change', function () {
        if ($(this).val()) {
            $('#related-item-wrapper').show();
            initSelect2(); // init select2 when related_to changes
        } else {
            $('#related-item-wrapper').hide();
            $('#related_id').val(null).trigger('change');
        }
    });

});

function clearForm(){
    $('#bookingForm')[0].reset();
    $('#booking_id').val('');
    $('#related-item-wrapper').addClass('hidden');
    $('#measures').val(null).trigger('change');
}

// Initialize select2
function initSelect2() {
    $('#measures').select2({
        placeholder: "Select measures",
        width: '100%',
        dropdownParent: $('#addModal')
    });

  $('#related_id').select2({
    placeholder: 'Search...',
    allowClear: true,
    width: '100%',
    dropdownParent: $('#addModal'),
    ajax: {
        url: "{{ route('ajax.rel-data') }}",
        dataType: 'json',
        delay: 300,
        data: function (params) {
            return {
                q: params.term,
                type: $('#related_to').val()
            };
        },
        processResults: function (data) { 
            return { results: data };
        }
    }
});

// When select2 value changes
$('#related_id').on('select2:select', function (e) {
    var data = e.params.data;

    // Fill customer name
    $('#customer_name').val(data.name);  // text is the selected label
    $('#door').val(data.building);  // text is the selected label
    $('#postcode').val(data.postcode);  // text is the selected label
    $('#city').val(data.city);  // text is the selected label
    $('#address').val(data.address1);  // text is the selected label
    $('#phone_number').val(data.phone_number);  // text is the selected label

    // You can also fill other fields if you return them from AJAX
});
    
}


// Edit
function editBooking(id){
    $.get(`/bookings/${id}/edit`, function(res){
        $('#modalTitle').text('Edit Booking');
        $('#bookingForm').attr('action', `/bookings/${id}`);
        $('#booking_id').val(res.id);

        $('#booking_type').val(res.booking_type);
        $('#related_to').val(res.related_to);
        $('#related_id').val(res.related_id);
        $('#customer_name').val(res.customer_name);
        $('#address').val(res.address);
        $('#phone_number').val(res.phone_number);
        $('#booking_date').val(res.booking_date);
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

// Delete
function deleteBooking(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This booking will be deleted permanently!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/bookings/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(() => {
                $('#bookingsTable').DataTable().ajax.reload();
                Swal.fire('Deleted!', 'Booking has been deleted.', 'success');
            });
        }
    });
}

function confirmUpdateStatus(id, selectEl) {
    const newStatus = selectEl.value;

    Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to update this booking status?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, update',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (!result.isConfirmed) {
            // revert dropdown if cancelled
            $('#bookingsTable').DataTable().ajax.reload(null, false);
            return;
        }

        updateBookingStatus(id, newStatus);
    });
}
function updateBookingStatus(id, status) {
    $.ajax({
        url: `/bookings/${id}`,
        type: 'PATCH',
        data: {
            status: status,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (res) {
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: res.message,
                timer: 1500,
                showConfirmButton: false
            });

            // reload table WITHOUT resetting pagination
            $('#bookingsTable').DataTable().ajax.reload(null, false);
        },
        error: function () {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Something went wrong!'
            });

            $('#bookingsTable').DataTable().ajax.reload(null, false);
        }
    });
}

openAssignModal = function(bookingId) {
    // Implement the logic to open the assign modal and load team members
    assignModal = document.getElementById('assignModal');
    assignModal.classList.remove('hidden');
    document.getElementById('assign_booking_id').value = bookingId;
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

