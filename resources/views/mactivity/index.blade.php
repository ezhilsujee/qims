 @include('employees.header')
 <!-- Page Wrapper -->
 <div class="page-wrapper">
     <div class="content">

         <!-- Breadcrumb -->
         <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
             <div class="my-auto mb-2">
                 <h2 class="mb-1">[DWM] - Daily Work Management </h2>
                
             </div>
             <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                 
                 <div class="me-2 mb-2">
                     <div class="dropdown">
                         <a href="javascript:void(0);"
                             class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                             data-bs-toggle="dropdown">
                             <i class="ti ti-file-export me-1"></i>Export
                         </a>
                         <ul class="dropdown-menu  dropdown-menu-end p-3">
                             
                             <li>
                                 <a href="{{ route('activities.export.excel') }}" class="dropdown-item rounded-1">
                                     <i class="ti ti-file-type-xls me-1"></i> Export as Excel
                                 </a>
                             </li>

                         </ul>
                     </div>
                 </div>
                 
             </div>
         </div>
         <!-- /Breadcrumb -->

         <div class="card">
             <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                 <h5>DWM Entry</h5>
            </div>
             <div class="card-body p-0">
                 <div class="custom-datatable-filter table-responsive">
                     <table class="table datatable table-bordered" data-page-length="100" cellpadding="5" cellspacing="0">
                         <thead>
                             <tr>
                                 <th>RELATED TO</th>
                                 <th>DESCRIPTION</th>
                                 @foreach($dates as $d)
                                   <!-- class="{{ $d['is_editable'] ? '' : 'bg-light text-muted' }}" -->
                                 <th>
                                    {{ $d['date']->format('D, d-M') }}
                                    @unless($d['is_editable'])
                                    <i class="ti ti-lock ms-1"></i>
                                    @endunless
                                    </th>
                                 @endforeach
                             </tr>
                         </thead>

                          {{-- TABLE BODY --}}
                <tbody>
                    @foreach($tasks as $task)
                        <tr>
                            <td>{{ $task->related_to }}</td>
                            <td>{{ $task->description }}</td>

                            @foreach($dates as $d)
                                @php
                                    $date        = $d['date'];
                                    $isEditable  = $d['is_editable'];

                                    $dateKey     = $task->id . '_' . $date->format('Y-m-d');
                                    $savedStatus = $activities[$dateKey]->status ?? '';
                                @endphp

                                <!-- class="{{ $isEditable ? '' : 'bg-light' }}" -->
                                <td>

                                    {{-- DROPDOWN FIELD --}}
                                    @if($task->input_field === 'dropdown')
                                        <select class="form-control task-status"
                                                data-taskid="{{ $task->id }}"
                                                data-date="{{ $date->format('Y-m-d') }}"
                                                data-userid="{{ auth()->id() }}"
                                                {{ $isEditable ? '' : 'disabled' }}>
                                            <option value="">Select</option>
                                            @foreach([
                                                'Yes','No','Completed','In Progress','Pending',
                                                'Hold','Yet to Start','Not Applicable Today'
                                            ] as $opt)
                                                <option value="{{ $opt }}"
                                                    {{ $savedStatus === $opt ? 'selected' : '' }}>
                                                    {{ $opt }}
                                                </option>
                                            @endforeach
                                        </select>

                                    {{-- TEXT INPUT --}}
                                    @else
                                        <input type="text"
                                               class="form-control task-input"
                                               value="{{ $savedStatus }}"
                                               placeholder="Enter value"
                                               data-taskid="{{ $task->id }}"
                                               data-date="{{ $date->format('Y-m-d') }}"
                                               data-userid="{{ auth()->id() }}"
                                               {{ $isEditable ? '' : 'readonly disabled' }}>
                                    @endif

                                </td>
                            @endforeach
                        </tr>
                        @endforeach
                     </tbody>
                     </table>
                 </div>
             </div>
         </div>

     </div>

     @include('footer')
     <script>
     $(document).ready(function() {

         // Dropdown change
         $(document).on('change', '.task-status', function() {
             saveActivity($(this).val(), $(this));
         });

         // Text input change
         $(document).on('change', '.task-input', function() {
             saveActivity($(this).val(), $(this));
         });

         function saveActivity(value, element) {
             let taskId = element.data('taskid');
             let date = element.data('date');
             let userId = element.data('userid');

             $.ajax({
                 url: "{{ route('manager.activity.store') }}",
                 type: "POST",
                 data: {
                     _token: "{{ csrf_token() }}",
                     task_id: taskId,
                     user_id: userId,
                     activity_date: date,
                     status: value
                 },
                 success: function(res) {
                     Swal.fire({
                         icon: 'success',
                         title: 'Saved!',
                         text: 'Activity updated successfully',
                         timer: 1500,
                         showConfirmButton: false
                     }).then(() => {
                         location.reload();
                     });
                 },
                 error: function(xhr) {
                     Swal.fire({
                         icon: 'error',
                         title: 'Error',
                         text: 'Something went wrong. Please try again.'
                     });
                     console.error(xhr.responseText);
                 }
             });

         }

     });
     </script>