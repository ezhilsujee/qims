<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from preadmin.dreamstechnologies.com/html/hrms/template-1/register.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 22 Oct 2025 05:09:04 GMT -->

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="Smarthr - Bootstrap Admin Template">
    <meta name="keywords" content="admin, estimates, bootstrap, business, html5, responsive, Projects">
    <meta name="author" content="Dreams technologies - Bootstrap Admin Template">
    <meta name="robots" content="noindex, nofollow">
    <title>QIMS</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png')}}">

    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/apple-touch-icon.png')}}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css')}}">

    <!-- Feather CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/icons/feather/feather.css')}}">

    <!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/tabler-icons/tabler-icons.min.css')}}">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css')}}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css')}}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css')}}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
    .text-danger {
        font-size: 13px;
        margin-top: 3px;
    }
    </style>
</head>

<body class="bg-white">

    <div id="global-loader" style="display: none;">
        <div class="page-loader"></div>
    </div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <div class="container-fuild">
            <div class="w-100 overflow-hidden position-relative flex-wrap d-block vh-100">
                <div class="row justify-content-center align-items-center vh-100 overflow-auto flex-wrap ">
                    <div class="col-md-4 mx-auto vh-100">
                        <form id="loginForm" class="vh-100">
                            <div class="vh-100 d-flex flex-column justify-content-between p-4 pb-0">
                                <div class="mx-auto mb-5 text-center w-50">
                                    <img src="{{ asset('assets/img/logo.svg')}}" class="img-fluid" alt="Logo">
                                </div>

                                <div>
                                    <div class="text-center mb-3">
                                        <h2 class="mb-2">Sign In</h2>
                                        <p class="mb-0">Please enter your details to sign in</p>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Email Address</label>
                                        <div class="input-group">
                                            <input type="text" name="email" id="email"
                                                class="form-control border-end-0">
                                            <span class="input-group-text border-start-0"><i
                                                    class="ti ti-mail"></i></span>
                                        </div>
                                        <span class="text-danger error-text email_error"></span>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <div class="pass-group">
                                            <input type="password" name="password" id="password"
                                                class="pass-input form-control">
                                            <span class="ti toggle-password ti-eye-off"></span>
                                        </div>
                                        <span class="text-danger error-text password_error"></span>
                                    </div>

                                    <!-- <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div class="text-end">
                                            <a href="#" class="link-danger">Forgot Password</a>
                                        </div>
                                    </div> -->

                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary w-100">Sign In</button>
                                    </div>
                                </div>

                                <div class="mt-5 pb-4 text-center">
                                    <p class="mb-0 text-gray-9">Copyright &copy; 2026 - QIMS</p>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- /Main Wrapper -->

    <!-- jQuery -->
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js')}}" type="81b0db4663713cff4678b878-text/javascript"></script>

    <!-- Bootstrap Core JS -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js')}}" type="81b0db4663713cff4678b878-text/javascript">
    </script>

    <!-- Feather Icon JS -->
    <script src="{{ asset('assets/js/feather.min.js')}}" type="81b0db4663713cff4678b878-text/javascript"></script>

    <!-- Custom JS -->
    <script src="{{ asset('assets/js/script.js')}}" type="81b0db4663713cff4678b878-text/javascript"></script>

    <script
        src="https://preadmin.dreamstechnologies.com/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
        data-cf-settings="81b0db4663713cff4678b878-|49" defer></script>
    <script defer
        src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
        integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
        data-cf-beacon='{"version":"2024.11.0","token":"3ca157e612a14eccbb30cf6db6691c29","server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}'
        crossorigin="anonymous"></script>
</body>

</html>
<script>
$(function() {
	$('#loginForm').on('submit', function(e) {
		e.preventDefault();

		$('.error-text').text(''); // clear errors

		$.ajax({
			url: "{{ route('employee.login.submit') }}",
			method: "POST",
			data: {
				email: $('#email').val(),
				password: $('#password').val(),
				_token: "{{ csrf_token() }}"
			},
			success: function(response) {
				 if (response.status === 'success') {
					Swal.fire({
						icon: 'success',
						title: 'Login Successful!',
						text: response.message,
						timer: 1500,
						showConfirmButton: true
					}).then(() => {
						window.location.href = "{{ route('employee.dashboard') }}"; // redirect to home/dashboard
					});
				}
			},
			 error: function(xhr) {
            // Validation errors (422) or unauthorized (401)
            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let message = '';
                for (let key in errors) {
                    message += errors[key].join(', ') + '\n';
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: message
                });
            } else if (xhr.status === 401) {
                let errors = xhr.responseJSON.errors;
                let message = '';
                for (let key in errors) {
                    message += errors[key].join(', ') + '\n';
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Login Failed',
                    text: message
                });
            }
        }
		});
	});
});
</script>
