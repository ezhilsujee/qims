/*
Author       : Dreamstechnologies
Template Name: Smarthr - Bootstrap Admin Template
*/
(function () {
    "use strict";
	
	//Earnings Append
	$(document).on('click', '.add-earnings', function() {
		var expandearning= 
		'<div class="row earning-add-row">'+
			'<div class="col-md-6">'+
				'<div class="mb-3">'+
					'<label class="form-label">Institution Name</label>'+
					'<input type="text" class="form-control">'+
				'</div>'+
			'</div>'+
			'<div class="col-md-6">'+
				'<div class="mb-3">'+
					'<label class="form-label">Course</label>'+
					'<input type="text" class="form-control">'+
				'</div>'+
			'</div>'+
			'<div class="col-md-6">'+
    '<div class="mb-3">'+
        '<label class="form-label">Start Date <span class="text-danger">*</span></label>'+
        '<div class="input-icon-end position-relative">'+
            '<input type="text" class="form-control datetimepicker" placeholder="dd/mm/yyyy">'+
            '<span class="input-icon-addon">'+
                '<i class="ti ti-calendar text-gray-7"></i>'+
            '</span>'+
        '</div>'+
    '</div>'+
'</div>'
+
                                '<div class="col-md-6">'+
                                    '<div class="mb-3">'+
                                        '<label class="form-label">End Date<span class="text-danger">*</span></label>'+
										'<div class="d-flex align-items-center">'+
                                        '<input type="text" class="form-control datetimepicker"  placeholder="dd/mm/yyyy"> '+    
										'<a href="#" class="link-danger ms-2 delete-earning"><i class="far fa-trash-alt"></i></a>'+        
										'<div>'+                          
                                    '</div>'+						
                                '</div>'+
		'</div>';
		$(".earning-row").append(expandearning);
		$('.select').select2({
		minimumResultsForSearch: -1,
		width: '100%'
	});
		return false;
	
	});

	// Remove earning
	$(document).on('click', '.delete-earning', function () {
		$(this).closest('.earning-add-row').remove();
		return false;
	});

	//Deduction Append
	$(document).on('click', '.add-deduction', function() {
		var expanddeduction= 
		'<div class="row deduction-add-row">'+
			'<div class="col-md-3">'+
				'<div class="mb-3">'+
					'<label class="form-label">TDS</label>'+
					'<input type="text" class="form-control">'+
				'</div>'+
			'</div>'+
			'<div class="col-md-3">'+
				'<div class="mb-3">'+
					'<label class="form-label">ESI</label>'+
					'<input type="text" class="form-control">'+
				'</div>'+
			'</div>'+
			'<div class="col-md-3">'+
				'<div class="mb-3">'+
					'<label class="form-label">PF</label>'+
					'<input type="text" class="form-control">' +                     
				'</div>'+
			'</div>'+
			'<div class="col-md-3 d-flex align-items-center">'+
				'<div class="mb-3">'+
					'<label class="form-label">Leave</label>'+
					'<input type="text" class="form-control">'+
				'</div>'+
			'</div>'+
			'<div class="col-md-3">'+
				'<div class="mb-3">'+
					'<label class="form-label">Prof.Tax</label>'+
					'<input type="text" class="form-control">'+                               
				'</div>	'+								
			'</div>'+
			'<div class="col-md-3">'+
				'<div class="mb-3">'+
					'<label class="form-label">Labour Welfare</label>'+
					'<input type="text" class="form-control">'+                                       
				'</div>'+									
			'</div>'+
			'<div class="col-md-3">'+
				'<div class="mb-3">'+
					'<label class="form-label">Others</label>'+
					'<div class="d-flex align-items-center">'+
					'<input type="text" class="form-control">'+
					'<a href="#" class="link-danger ms-2 delete-deduction"><i class="far fa-trash-alt"></i></a>'+
					'</div>'+
				'</div>'+									
			'</div>'+
		'</div>';
		$(".deduction-row").append(expanddeduction);
		$('.select').select2({
		minimumResultsForSearch: -1,
		width: '100%'
	});
		return false;
	
	});

	// Remove earning
	$(document).on('click', '.delete-deduction', function () {
		$(this).closest('.deduction-add-row').remove();
	return false;
	});
	
})();

//Add Experience
$(document).on('click', '.add-experience', function() {
    var addExperience = 
    '<div class="row experience-add-row">'+

        '<div class="col-md-6">'+
            '<div class="mb-3">'+
                '<label class="form-label">Previous Company Name <span class="text-danger">*</span></label>'+
                '<input type="text" class="form-control">'+
            '</div>'+
        '</div>'+

        '<div class="col-md-6">'+
            '<div class="mb-3">'+
                '<label class="form-label">Designation <span class="text-danger">*</span></label>'+
                '<input type="text" class="form-control">'+
            '</div>'+
        '</div>'+

        '<div class="col-md-6">'+
            '<div class="mb-3">'+
                '<label class="form-label">Start Date <span class="text-danger">*</span></label>'+
                
                    '<input type="text" class="form-control datetimepicker" placeholder="dd/mm/yyyy">'+
                   

            '</div>'+
        '</div>'+

        '<div class="col-md-6">'+
            '<div class="mb-3">'+
                '<label class="form-label">End Date <span class="text-danger">*</span></label>'+
                '<div class="d-flex align-items-center input-icon-end position-relative">'+
                    '<input type="text" class="form-control datetimepicker" placeholder="dd/mm/yyyy">'+
                    '<a href="#" class="link-danger ms-3 delete-experience"><i class="far fa-trash-alt"></i></a>'+
                '</div>'+
            '</div>'+
        '</div>'+

        '<div class="col-md-6">'+
            '<div class="mb-3">'+
                '<label class="form-label">Job Position / Title <span class="text-danger">*</span></label>'+
                '<input type="text" class="form-control">'+
            '</div>'+
        '</div>'+

        '<div class="col-md-6">'+
            '<div class="mb-3">'+
                '<label class="form-label">Salary <span class="text-danger">*</span></label>'+
                '<input type="text" class="form-control">'+
            '</div>'+
        '</div>'+

        '<div class="col-md-12">'+
            '<div class="mb-3">'+
                '<label class="form-label">Reason for leaving <span class="text-danger">*</span></label>'+
                '<input type="text" class="form-control">'+
            '</div>'+
        '</div>'+

    '</div>';

    $(".experience-row").append(addExperience);

    // Reinitialize datetimepicker for newly added fields
    flatpickr(".datetimepicker", { dateFormat: "d/m/Y" });

    return false;
});

// Remove experience row
$(document).on('click', '.delete-experience', function () {
    $(this).closest('.experience-add-row').remove();
    return false;
});

$('.datetimepicker').datetimepicker({
    format: 'd/m/Y',
    timepicker: false
});
