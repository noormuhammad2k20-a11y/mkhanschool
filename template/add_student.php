<?php
include 'include/db.php';
check_login();
include 'include/header.php';
?>
<div class="container py-2">
    <div class="card shadow rounded border-0">
        <div class="card-body">
            <h4 class="text-center mb-4 text-white">Student Admission Form</h4>
            <!-- Step Indicators -->
            <ul class="step-indicators d-flex justify-content-between mb-4 list-unstyled">
                <li class="step-item active" data-step="0">
                    <div class="step-circle">1</div>
                    <small>Basic Info</small>
                </li>
                <li class="step-item" data-step="1">
                    <div class="step-circle">2</div>
                    <small>Admission</small>
                </li>
                <li class="step-item" data-step="2">
                    <div class="step-circle">3</div>
                    <small>Contact Info</small>
                </li>
            </ul>
            <form id="admissionWizard" method="post" action="save_admission.php" enctype="multipart/form-data" novalidate>
<!-- Step 1 -->
<div class="wizard-step">
<div class="form-group mb-3">
    <label for="grNo">GR No.</label>
    <input type="text" class="form-control" name="gr_no" id="grNo" required>
    <div class="invalid-feedback" id="grNoFeedback">Please provide a valid GR No.</div>
</div>

<div class="form-group mb-3">
    <label for="studentName">Student Name</label>
    <input type="text" class="form-control" name="student_name" id="studentName" placeholder="Enter Student Name" required>
    <!-- <div class="invalid-feedback" id="studentNameFeedback"></div> -->
</div>

<div class="form-group mb-3">
    <label for="fatherName">Father’s Name</label>
    <input type="text" class="form-control" name="father_name" id="fatherName" placeholder="Enter Father's Name" required>
    <!-- <div class="invalid-feedback" id="fatherNameFeedback"></div> -->
</div>
    <div class="form-group mb-3">
        <label for="dob">Date of Birth</label>
        <input type="date" class="form-control" name="dob" id="dob" required>
    </div>
    <div class="form-group mb-3">
        <label for="gender">Gender</label>
        <select class="form-control" name="gender" id="gender" required>
            <option value="">-- Select Gender --</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>
    </div>
    <div class="d-flex justify-content-end">
        <button type="button" class="btn btn-primary next-step">Next</button>
    </div>
</div>

<!-- Step 2 -->
<div class="wizard-step d-none">
    <div class="form-group mb-3">
        <label for="class">Class Admitted</label>
        <input type="text" class="form-control" name="class_admitted" id="class" placeholder="Enter Class Admitted" required>
    </div>

    <div class="form-group mb-3">
        <label for="currentClass">Current Class</label>
        <input type="text" class="form-control" name="current_class" id="currentClass" placeholder="Enter Current Class" required>
    </div>

    <div class="form-group mb-3">
        <label for="admissionDate">Date of Admission</label>
        <input type="date" class="form-control" name="admission_date" id="admissionDate" required>
    </div>
    <div class="form-group mb-3">
        <label for="previousSchool">Previous School</label>
        <input type="text" class="form-control" name="previous_school" id="previousSchool" placeholder="Enter Previous School" required>
    </div>

    <div class="form-group mb-3">
        <label for="placeofbirth">Place Of Birth</label>
        <input type="text" class="form-control" name="placeofbirth" id="placeofbirth" placeholder="Enter Place OfS Birth" required>
    </div>

    <div class="form-group mb-3">
        <label for="address">Residential Address</label>
        <textarea class="form-control" name="address" id="address" rows="3" placeholder="Enter Residential Address" required></textarea>
    </div>
    <div class="d-flex justify-content-between">
        <button type="button" class="btn btn-secondary prev-step">Back</button>
        <button type="button" class="btn btn-primary next-step">Next</button>
    </div>
</div>


<!-- Step 3 -->
<div class="wizard-step d-none">
    <div class="form-group mb-3">
        <label for="phone">Contact Number</label>
        <input type="text" class="form-control" name="phone" id="phone" placeholder="Enter Contact Number" required>
    </div>

    <div class="form-group mb-3">
        <label for="status">Status</label>
        <select name="status" id="status" class="form-control" required>
            <option value="">-- Select Status --</option>
            <option value="Regular">Regular</option>
            <option value="Irregular">Irregular</option>
        </select>
    </div>

    <div class="form-group mb-3">
        <label for="current_school">Current School Name</label>
        <input type="text" class="form-control" name="current_school" id="current_school" placeholder="Enter Current School Name" required>
    </div>
    <div class="form-group mb-3">
        <label for="religion">Religion</label>
        <input type="text" class="form-control" name="religion" id="religion" placeholder="Enter Religion" required>
    </div>
    <div class="form-group mb-3">
        <label for="caste">Caste</label>
        <input type="text" class="form-control" name="caste" id="caste" placeholder="Enter Caste" required>
    </div>
    <div class="form-group mb-3">
        <label for="photo">Student Photo</label>
        <input type="file" class="form-control" name="photo" id="photo" accept="image/*" required>
    </div>
    <div class="d-flex justify-content-between">
        <button type="button" class="btn btn-secondary prev-step">Back</button>
        <button type="submit" class="btn btn-success">Submit</button>
    </div>
</div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Labels, form text, table text → white */
    label,
    .form-control,
    .form-select,
    table,
    th,
    td,
    .step-indicators small {
        color: #fff !important;
    }

    /* Step indicators */
    .step-indicators .step-item {
        text-align: center;
        flex: 1;
        position: relative;
        color: #fff !important;
    }

    .step-indicators .step-item::after {
        content: '';
        position: absolute;
        top: 12px;
        right: -50%;
        height: 2px;
        width: 100%;
        background: #dee2e6;
        z-index: -1;
    }

    .step-indicators .step-item:last-child::after {
        display: none;
    }

    .step-indicators .step-circle {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #6c757d;
        /* inactive gray */
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 5px;
        font-weight: bold;
        color: #fff !important;
    }

    .step-indicators .step-item.active .step-circle {
        background: #0d6efd;
        color: #fff !important;
    }

    .wizard-step {
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateX(20px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
</style>
<script>
$(document).ready(function() {
    let currentStep = 0;
    const steps = $(".wizard-step");
    const stepIndicators = $(".step-item");

    function showStep(step) {
        steps.addClass("d-none").eq(step).removeClass("d-none");
        stepIndicators.removeClass("active").eq(step).addClass("active");
        toggleNextButton();
    }
    $(".next-step").click(function() {
        let inputs = steps.eq(currentStep).find("input, select, textarea");
        let valid = true;
        inputs.each(function() {
            if ($(this).prop("required") && !$(this).val()) {
                $(this).addClass("is-invalid");
                valid = false;
            } else {
                $(this).removeClass("is-invalid");
            }
        });
        if(valid && currentStep < steps.length - 1){
            currentStep++;
            showStep(currentStep);
        }
    });

    $(".prev-step").click(function() {
        if(currentStep > 0){
            currentStep--;
            showStep(currentStep);
        }
    });

    const notyf = new Notyf({
        position: { x:'right', y:'top' },
        dismissible:true,
        types:[
            { type:'success', background:'#1abc9c', icon:{className:'material-icons', tagName:'i', text:'check_circle'}, duration:4000 },
            { type:'error', background:'#e74c3c', icon:{className:'material-icons', tagName:'i', text:'error'}, duration:4000 }
        ]
    });

    // === Live Check Function ===
    function liveCheck(inputId, postKey, feedbackId) {
        $("#" + inputId).on("input blur", function() {
            let val = $(this).val().trim();
            if(!val){
                $(this).removeClass("is-valid is-invalid");
                $("#" + feedbackId).text('');
                toggleNextButton();
                return;
            }

            $.ajax({
                url: "check_grno.php",
                type: "POST",
                data: { [postKey]: val },
                dataType: "json",
                success: function(response){
                    if(response.exists){
                        $("#" + inputId).removeClass("is-valid").addClass("is-invalid");
                        $("#" + feedbackId).text(response.message);
                    } else {
                        $("#" + inputId).removeClass("is-invalid").addClass("is-valid");
                        $("#" + feedbackId).text('');
                    }
                    toggleNextButton();
                }
            });
        });
    }
    liveCheck("grNo", "gr_no", "grNoFeedback");
   
    $("#admissionWizard").submit(function(e){
        e.preventDefault();
        $('.is-invalid').removeClass('is-invalid');

        let formData = new FormData(this);
        $.ajax({
            url: $(this).attr("action"),
            type: "POST",
            data: formData,
            contentType:false,
            processData:false,
            dataType:'json',
            success:function(response){
                notyf.open({ type:'success', message: response.message || 'Student admission saved successfully!' });
                
                // ===== Reset the form and validation classes =====
                $("#admissionWizard")[0].reset();
                $("#admissionWizard").find("input, select, textarea").removeClass("is-valid is-invalid");
                
                // ===== Reset wizard to first step =====
                currentStep = 0;
                showStep(currentStep);
                
                // ===== Update next button state =====
                toggleNextButton();
            },
            error:function(jqXHR){
                let response;
                try { response = JSON.parse(jqXHR.responseText); }
                catch(e){ response = { status:'error', message:'Server returned an invalid response.' }; }

                if(jqXHR.status===409 && response.field){
                    $('#' + response.field).addClass('is-invalid');
                    notyf.open({ type:'error', message: response.message });
                    if(['grNo'].includes(response.field)){
                        showStep(0);
                    }
                } else {
                    notyf.open({ type:'error', message: response.message || 'Something went wrong! Please try again.' });
                }
            }
        });
    });

    function toggleNextButton(){
        let inputs = steps.eq(currentStep).find("input, select, textarea");
        let allValid = true;
        inputs.each(function(){
            if($(this).prop("required") && !$(this).val()){
                allValid = false; return false;
            }
            if($(this).hasClass("is-invalid")){
                allValid = false; return false;
            }
        });
        $(".next-step").prop("disabled", !allValid);
    }

    $("input, select, textarea").on("input change", function(){
        if($(this).val()){
            $(this).removeClass("is-invalid").addClass("is-valid");
        } else {
            $(this).removeClass("is-valid").addClass("is-invalid");
        }
        toggleNextButton();
    });

    toggleNextButton();
});
</script>



<?php include 'include/footer.php'; ?>