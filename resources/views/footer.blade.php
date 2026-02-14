<div class="footer d-sm-flex align-items-center justify-content-between border-top bg-white p-3">
    <p class="mb-0">2026 &copy; Quality Technology.</p>
    <p>Designed &amp; Developed By <a href="javascript:void(0);" class="text-primary">Quality Infotech</a></p>
</div>

</div>
<!-- /Page Wrapper -->

<!-- Add Leaves -->
<div class="modal fade" id="add_leaves">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add Leave</h4>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x"></i>
                </button>
            </div>
            <form action="./employee-dashboard.html">
                <div class="modal-body pb-0">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Employee Name</label>
                                <select class="select">
                                    <option>Select</option>
                                    <option>Anthony Lewis</option>
                                    <option>Brian Villalobos</option>
                                    <option>Harvey Smith</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Leave Type</label>
                                <select class="select">
                                    <option>Select</option>
                                    <option>Medical Leave</option>
                                    <option>Casual Leave</option>
                                    <option>Annual Leave</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">From </label>
                                <div class="input-icon-end position-relative">
                                    <input type="text" class="form-control datetimepicker" placeholder="dd/mm/yyyy">
                                    <span class="input-icon-addon">
                                        <i class="ti ti-calendar text-gray-7"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">To </label>
                                <div class="input-icon-end position-relative">
                                    <input type="text" class="form-control datetimepicker" placeholder="dd/mm/yyyy">
                                    <span class="input-icon-addon">
                                        <i class="ti ti-calendar text-gray-7"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">No of Days</label>
                                <input type="text" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Remaining Days</label>
                                <input type="text" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Reason</label>
                                <textarea class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Leaves</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- /Add Leaves -->

<!-- Edit Task -->
<div class="modal fade" id="edit_task">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Task </h4>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x"></i>
                </button>
            </div>
            <form action="./employee-dashboard.html">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label">Todo Title</label>
                                <input type="text" class="form-control" value="Patient appointment booking">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Due Date</label>
                                <div class="input-icon-end position-relative">
                                    <input type="text" class="form-control datetimepicker" placeholder="dd/mm/yyyy">
                                    <span class="input-icon-addon">
                                        <i class="ti ti-calendar text-gray-7"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Project</label>
                                <select class="select">
                                    <option>Select</option>
                                    <option selected>Office Management</option>
                                    <option>Clinic Management </option>
                                    <option>Educational Platform</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label me-2">Team Members</label>
                                <input class="input-tags form-control" placeholder="Add new" type="text"
                                    data-role="tagsinput" name="Label" value="Jerald,Andrew,Philip,Davis">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tag</label>
                                <select class="select">
                                    <option>Select</option>
                                    <option>Internal</option>
                                    <option selected>Projects</option>
                                    <option>Meetings</option>
                                    <option>Reminder</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="select">
                                    <option>Select</option>
                                    <option selected>Inprogress</option>
                                    <option>Completed</option>
                                    <option>Pending</option>
                                    <option>Onhold</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Priority</label>
                                <select class="select">
                                    <option>Select</option>
                                    <option selected>Medium</option>
                                    <option>High</option>
                                    <option>Low</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Who Can See this Task?</label>
                            <div class="d-flex align-items-center">
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault4">
                                    <label class="form-check-label text-dark" for="flexRadioDefault4">
                                        Public
                                    </label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault5" checked="">
                                    <label class="form-check-label text-dark" for="flexRadioDefault5">
                                        Private
                                    </label>
                                </div>
                                <div class="form-check ">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault6">
                                    <label class="form-check-label text-dark" for="flexRadioDefault6">
                                        Admin Only
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Descriptions</label>
                                <div class="summernote"></div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Upload Attachment</label>
                            <div class="bg-light rounded p-2">
                                <div class="profile-uploader border-bottom mb-2 pb-2">
                                    <div class="drag-upload-btn btn btn-sm btn-white border px-3">
                                        Select File
                                        <input type="file" class="form-control image-sign" multiple="">
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between border-bottom mb-2 pb-2">
                                    <div class="d-flex align-items-center">
                                        <h6 class="fs-12 fw-medium me-1">Logo.zip</h6>
                                        <span class="badge badge-soft-info">21MB </span>
                                    </div>
                                    <a href="#" class="btn btn-sm btn-icon"><i class="ti ti-trash"></i></a>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <h6 class="fs-12 fw-medium me-1">Files.zip</h6>
                                        <span class="badge badge-soft-info">25MB </span>
                                    </div>
                                    <a href="#" class="btn btn-sm btn-icon"><i class="ti ti-trash"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- /Edit Task -->

<!-- Delete Modal -->
<div class="modal fade" id="delete_modal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center">
                <span class="avatar avatar-xl bg-transparent-danger text-danger mb-3">
                    <i class="ti ti-trash-x fs-36"></i>
                </span>
                <h4 class="mb-1">Confirm Delete</h4>
                <p class="mb-3">You want to delete all the marked items, this cant be undone once you delete.
                </p>
                <div class="d-flex justify-content-center">
                    <a href="javascript:void(0);" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</a>
                    <a href="./employee-dashboard.html" class="btn btn-danger">Yes, Delete</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Delete Modal -->

</div>
<!-- /Main Wrapper -->

<!-- jQuery -->

<script data-cfasync="false"
    src="https://preadmin.dreamstechnologies.com/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js">
</script>
<script src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/js/jquery-3.7.1.min.js"></script>

<!-- Bootstrap Core JS -->
<script src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/js/bootstrap.bundle.min.js"></script>

<!-- Feather Icon JS -->
<script src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/js/feather.min.js"></script>

<!-- Slimscroll JS -->
<script src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/js/jquery.slimscroll.min.js"></script>

<!-- Summernote JS -->
<script
    src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/plugins/summernote/summernote-lite.min.js">
</script>

<!-- Sticky Sidebar JS -->
<script
    src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/plugins/theia-sticky-sidebar/ResizeSensor.js">
</script>
<script
    src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/plugins/theia-sticky-sidebar/theia-sticky-sidebar.js">
</script>

<!-- Color Picker JS -->
<script
    src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/plugins/@simonwep/pickr/pickr.es5.min.js">
</script>

<!-- Datatable JS -->
<script src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/js/jquery.dataTables.min.js"></script>
<script src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/js/dataTables.bootstrap5.min.js">
</script>

<!-- Datetimepicker JS -->
<script src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/js/moment.min.js"></script>

<!-- Daterangepikcer JS -->
<script src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/js/moment.min.js"></script>
<script
    src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/plugins/daterangepicker/daterangepicker.js">
</script>
<script src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/js/bootstrap-datetimepicker.min.js">
</script>

<!-- Select2 JS -->
<script src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/plugins/select2/js/select2.min.js">
</script>

<!-- Custom JS -->
<script src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/js/theme-colorpicker.js"></script>
<script src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/js/script.js"></script>

<script src="https://preadmin.dreamstechnologies.com/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
    data-cf-settings="bffae83347eb3f706e6d5cbe-|49" defer></script>
<script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
    integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
    data-cf-beacon='{"version":"2024.11.0","token":"3ca157e612a14eccbb30cf6db6691c29","server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}'
    crossorigin="anonymous"></script>
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<body>


    <!-- Mirrored from preadmin.dreamstechnologies.com/html/hrms/template-1/employee-dashboard.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 22 Oct 2025 05:08:18 GMT -->

    </html>