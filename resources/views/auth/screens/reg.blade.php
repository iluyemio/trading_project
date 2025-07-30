@extends('auth.layout.app')
@section('auth')
    <style>
        .error-message {
            color: #dc3545;
            font-size: 0.875em;
            margin-top: 5px;
            display: none;
        }

        .input-field.error input,
        .input-field.error select {
            border-color: #dc3545;
        }

        .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid #ffffff;
            border-top: 2px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .alert {
            padding: 15px;
            margin: 20px 0;
            border-radius: 8px;
            display: none;
        }

        .alert.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .hidden {
            display: none;
        }
    </style>
    <a href="/" class="site-logo">
    </a>
    <header>Sign Up to Start Trading</header>
    <div class="text login-text">Already have an account? <a href="/sign-in">Login now</a></div>

    <div id="alert-success" class="alert success"></div>
    <div id="alert-error" class="alert error"></div>

    <form action="#">
        @csrf()
        <div class="form first">
            <div class="details personal">

                <div class="fields">
                    <div class="input-field">
                        <label>First Name</label>
                        <input type="text" placeholder="Enter your First name" required>
                        <div class="error-message"></div>
                    </div>

                    <div class="input-field">
                        <label>Last Name</label>
                        <input type="text" placeholder="Enter your Last name" required>
                        <div class="error-message"></div>
                    </div>

                    <div class="input-field">
                        <label>Phone Number</label>
                        <input type="number" placeholder="Enter phone number" required>
                        <div class="error-message"></div>
                    </div>

                    <div class="input-field">
                        <label>Username</label>
                        <input type="text" placeholder="Enter username" required>
                        <div class="error-message"></div>
                    </div>

                    <div class="input-field">
                        <label>Email</label>
                        <input type="text" placeholder="Enter your email" required>
                        <div class="error-message"></div>
                    </div>

                    <div class="input-field">
                        <label>Country</label>
                        <select required>
                            <option disabled selected>Country</option>
                            <option value="Afghanistan">Afghanistan</option>
                            <option value="Aland Islands">Aland Islands</option>
                            <option value="Albania">Albania</option>
                            <option value="Algeria">Algeria</option>
                            <option value="American Samoa">American Samoa</option>
                            <option value="Andorra">Andorra</option>
                            <option value="Angola">Angola</option>
                            <option value="Anguilla">Anguilla</option>
                            <option value="Antarctica">Antarctica</option>
                            <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                            <option value="Argentina">Argentina</option>
                            <option value="Armenia">Armenia</option>
                            <option value="Aruba">Aruba</option>
                            <option value="Australia">Australia</option>
                            <option value="Austria">Austria</option>
                            <option value="Azerbaijan">Azerbaijan</option>
                            <option value="Bahamas">Bahamas</option>
                            <option value="Bahrain">Bahrain</option>
                            <option value="Bangladesh">Bangladesh</option>
                            <option value="Barbados">Barbados</option>
                            <option value="Belarus">Belarus</option>
                            <option value="Belgium">Belgium</option>
                            <option value="Belize">Belize</option>
                            <option value="Benin">Benin</option>
                            <option value="Bermuda">Bermuda</option>
                            <option value="Bhutan">Bhutan</option>
                            <option value="Bolivia">Bolivia</option>
                            <option value="Bonaire, Sint Eustatius and Saba">Bonaire, Sint Eustatius and Saba</option>
                            <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                            <option value="Botswana">Botswana</option>
                            <option value="Bouvet Island">Bouvet Island</option>
                            <option value="Brazil">Brazil</option>
                            <option value="British Indian Ocean Territory">British Indian Ocean Territory</option>
                            <option value="Brunei Darussalam">Brunei Darussalam</option>
                            <option value="Bulgaria">Bulgaria</option>
                            <option value="Burkina Faso">Burkina Faso</option>
                            <option value="Burundi">Burundi</option>
                            <option value="Cambodia">Cambodia</option>
                            <option value="Cameroon">Cameroon</option>
                            <option value="Canada">Canada</option>
                            <option value="Cape Verde">Cape Verde</option>
                            <option value="Cayman Islands">Cayman Islands</option>
                            <option value="Central African Republic">Central African Republic</option>
                            <option value="Chad">Chad</option>
                            <option value="Chile">Chile</option>
                            <option value="China">China</option>
                            <option value="Christmas Island">Christmas Island</option>
                            <option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
                            <option value="Colombia">Colombia</option>
                            <option value="Comoros">Comoros</option>
                            <option value="Congo">Congo</option>
                            <option value="Congo, Democratic Republic of the Congo">Congo, Democratic Republic of the Congo
                            </option>
                            <option value="Cook Islands">Cook Islands</option>
                            <option value="Costa Rica">Costa Rica</option>
                            <option value="Cote D'Ivoire">Cote D'Ivoire</option>
                            <option value="Croatia">Croatia</option>
                            <option value="Cuba">Cuba</option>
                            <option value="Curacao">Curacao</option>
                            <option value="Cyprus">Cyprus</option>
                            <option value="Czech Republic">Czech Republic</option>
                            <option value="Denmark">Denmark</option>
                            <option value="Djibouti">Djibouti</option>
                            <option value="Dominica">Dominica</option>
                            <option value="Dominican Republic">Dominican Republic</option>
                            <option value="Ecuador">Ecuador</option>
                            <option value="Egypt">Egypt</option>
                            <option value="El Salvador">El Salvador</option>
                            <option value="Equatorial Guinea">Equatorial Guinea</option>
                            <option value="Eritrea">Eritrea</option>
                            <option value="Estonia">Estonia</option>
                            <option value="Ethiopia">Ethiopia</option>
                            <option value="Falkland Islands (Malvinas)">Falkland Islands (Malvinas)</option>
                            <option value="Faroe Islands">Faroe Islands</option>
                            <option value="Fiji">Fiji</option>
                            <option value="Finland">Finland</option>
                            <option value="France">France</option>
                            <option value="French Guiana">French Guiana</option>
                            <option value="French Polynesia">French Polynesia</option>
                            <option value="French Southern Territories">French Southern Territories</option>
                            <option value="Gabon">Gabon</option>
                            <option value="Gambia">Gambia</option>
                            <option value="Georgia">Georgia</option>
                            <option value="Germany">Germany</option>
                            <option value="Ghana">Ghana</option>
                            <option value="Gibraltar">Gibraltar</option>
                            <option value="Greece">Greece</option>
                            <option value="Greenland">Greenland</option>
                            <option value="Grenada">Grenada</option>
                            <option value="Guadeloupe">Guadeloupe</option>
                            <option value="Guam">Guam</option>
                            <option value="Guatemala">Guatemala</option>
                            <option value="Guernsey">Guernsey</option>
                            <option value="Guinea">Guinea</option>
                            <option value="Guinea-Bissau">Guinea-Bissau</option>
                            <option value="Guyana">Guyana</option>
                            <option value="Haiti">Haiti</option>
                            <option value="Heard Island and Mcdonald Islands">Heard Island and Mcdonald Islands</option>
                            <option value="Holy See (Vatican City State)">Holy See (Vatican City State)</option>
                            <option value="Honduras">Honduras</option>
                            <option value="Hong Kong">Hong Kong</option>
                            <option value="Hungary">Hungary</option>
                            <option value="Iceland">Iceland</option>
                            <option value="India">India</option>
                            <option value="Indonesia">Indonesia</option>
                            <option value="Iran, Islamic Republic of">Iran, Islamic Republic of</option>
                            <option value="Iraq">Iraq</option>
                            <option value="Ireland">Ireland</option>
                            <option value="Isle of Man">Isle of Man</option>
                            <option value="Israel">Israel</option>
                            <option value="Italy">Italy</option>
                            <option value="Jamaica">Jamaica</option>
                            <option value="Japan">Japan</option>
                            <option value="Jersey">Jersey</option>
                            <option value="Jordan">Jordan</option>
                            <option value="Kazakhstan">Kazakhstan</option>
                            <option value="Kenya">Kenya</option>
                            <option value="Kiribati">Kiribati</option>
                            <option value="Korea, Democratic People's Republic of">Korea, Democratic People's Republic of
                            </option>
                            <option value="Korea, Republic of">Korea, Republic of</option>
                            <option value="Kosovo">Kosovo</option>
                            <option value="Kuwait">Kuwait</option>
                            <option value="Kyrgyzstan">Kyrgyzstan</option>
                            <option value="Lao People's Democratic Republic">Lao People's Democratic Republic</option>
                            <option value="Latvia">Latvia</option>
                            <option value="Lebanon">Lebanon</option>
                            <option value="Lesotho">Lesotho</option>
                            <option value="Liberia">Liberia</option>
                            <option value="Libyan Arab Jamahiriya">Libyan Arab Jamahiriya</option>
                            <option value="Liechtenstein">Liechtenstein</option>
                            <option value="Lithuania">Lithuania</option>
                            <option value="Luxembourg">Luxembourg</option>
                            <option value="Macao">Macao</option>
                            <option value="Macedonia, the Former Yugoslav Republic of">Macedonia, the Former Yugoslav
                                Republic of</option>
                            <option value="Madagascar">Madagascar</option>
                            <option value="Malawi">Malawi</option>
                            <option value="Malaysia">Malaysia</option>
                            <option value="Maldives">Maldives</option>
                            <option value="Mali">Mali</option>
                            <option value="Malta">Malta</option>
                            <option value="Marshall Islands">Marshall Islands</option>
                            <option value="Martinique">Martinique</option>
                            <option value="Mauritania">Mauritania</option>
                            <option value="Mauritius">Mauritius</option>
                            <option value="Mayotte">Mayotte</option>
                            <option value="Mexico">Mexico</option>
                            <option value="Micronesia, Federated States of">Micronesia, Federated States of</option>
                            <option value="Moldova, Republic of">Moldova, Republic of</option>
                            <option value="Monaco">Monaco</option>
                            <option value="Mongolia">Mongolia</option>
                            <option value="Montenegro">Montenegro</option>
                            <option value="Montserrat">Montserrat</option>
                            <option value="Morocco">Morocco</option>
                            <option value="Mozambique">Mozambique</option>
                            <option value="Myanmar">Myanmar</option>
                            <option value="Namibia">Namibia</option>
                            <option value="Nauru">Nauru</option>
                            <option value="Nepal">Nepal</option>
                            <option value="Netherlands">Netherlands</option>
                            <option value="Netherlands Antilles">Netherlands Antilles</option>
                            <option value="New Caledonia">New Caledonia</option>
                            <option value="New Zealand">New Zealand</option>
                            <option value="Nicaragua">Nicaragua</option>
                            <option value="Niger">Niger</option>
                            <option value="Nigeria">Nigeria</option>
                            <option value="Niue">Niue</option>
                            <option value="Norfolk Island">Norfolk Island</option>
                            <option value="Northern Mariana Islands">Northern Mariana Islands</option>
                            <option value="Norway">Norway</option>
                            <option value="Oman">Oman</option>
                            <option value="Pakistan">Pakistan</option>
                            <option value="Palau">Palau</option>
                            <option value="Palestinian Territory, Occupied">Palestinian Territory, Occupied</option>
                            <option value="Panama">Panama</option>
                            <option value="Papua New Guinea">Papua New Guinea</option>
                            <option value="Paraguay">Paraguay</option>
                            <option value="Peru">Peru</option>
                            <option value="Philippines">Philippines</option>
                            <option value="Pitcairn">Pitcairn</option>
                            <option value="Poland">Poland</option>
                            <option value="Portugal">Portugal</option>
                            <option value="Puerto Rico">Puerto Rico</option>
                            <option value="Qatar">Qatar</option>
                            <option value="Reunion">Reunion</option>
                            <option value="Romania">Romania</option>
                            <option value="Russian Federation">Russian Federation</option>
                            <option value="Rwanda">Rwanda</option>
                            <option value="Saint Barthelemy">Saint Barthelemy</option>
                            <option value="Saint Helena">Saint Helena</option>
                            <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                            <option value="Saint Lucia">Saint Lucia</option>
                            <option value="Saint Martin">Saint Martin</option>
                            <option value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
                            <option value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
                            <option value="Samoa">Samoa</option>
                            <option value="San Marino">San Marino</option>
                            <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                            <option value="Saudi Arabia">Saudi Arabia</option>
                            <option value="Senegal">Senegal</option>
                            <option value="Serbia">Serbia</option>
                            <option value="Serbia and Montenegro">Serbia and Montenegro</option>
                            <option value="Seychelles">Seychelles</option>
                            <option value="Sierra Leone">Sierra Leone</option>
                            <option value="Singapore">Singapore</option>
                            <option value="Sint Maarten">Sint Maarten</option>
                            <option value="Slovakia">Slovakia</option>
                            <option value="Slovenia">Slovenia</option>
                            <option value="Solomon Islands">Solomon Islands</option>
                            <option value="Somalia">Somalia</option>
                            <option value="South Africa">South Africa</option>
                            <option value="South Georgia and the South Sandwich Islands">South Georgia and the South
                                Sandwich Islands</option>
                            <option value="South Sudan">South Sudan</option>
                            <option value="Spain">Spain</option>
                            <option value="Sri Lanka">Sri Lanka</option>
                            <option value="Sudan">Sudan</option>
                            <option value="Suriname">Suriname</option>
                            <option value="Svalbard and Jan Mayen">Svalbard and Jan Mayen</option>
                            <option value="Swaziland">Swaziland</option>
                            <option value="Sweden">Sweden</option>
                            <option value="Switzerland">Switzerland</option>
                            <option value="Syrian Arab Republic">Syrian Arab Republic</option>
                            <option value="Taiwan, Province of China">Taiwan, Province of China</option>
                            <option value="Tajikistan">Tajikistan</option>
                            <option value="Tanzania, United Republic of">Tanzania, United Republic of</option>
                            <option value="Thailand">Thailand</option>
                            <option value="Timor-Leste">Timor-Leste</option>
                            <option value="Togo">Togo</option>
                            <option value="Tokelau">Tokelau</option>
                            <option value="Tonga">Tonga</option>
                            <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                            <option value="Tunisia">Tunisia</option>
                            <option value="Turkey">Turkey</option>
                            <option value="Turkmenistan">Turkmenistan</option>
                            <option value="Turks and Caicos Islands">Turks and Caicos Islands</option>
                            <option value="Tuvalu">Tuvalu</option>
                            <option value="Uganda">Uganda</option>
                            <option value="Ukraine">Ukraine</option>
                            <option value="United Arab Emirates">United Arab Emirates</option>
                            <option value="United Kingdom">United Kingdom</option>
                            <option value="United States">United States</option>
                            <option value="United States Minor Outlying Islands">United States Minor Outlying Islands
                            </option>
                            <option value="Uruguay">Uruguay</option>
                            <option value="Uzbekistan">Uzbekistan</option>
                            <option value="Vanuatu">Vanuatu</option>
                            <option value="Venezuela">Venezuela</option>
                            <option value="Viet Nam">Viet Nam</option>
                            <option value="Virgin Islands, British">Virgin Islands, British</option>
                            <option value="Virgin Islands, U.s.">Virgin Islands, U.s.</option>
                            <option value="Wallis and Futuna">Wallis and Futuna</option>
                            <option value="Western Sahara">Western Sahara</option>
                            <option value="Yemen">Yemen</option>
                            <option value="Zambia">Zambia</option>
                            <option value="Zimbabwe">Zimbabwe</option>
                        </select>
                        <div class="error-message"></div>
                    </div>

                    <div class="input-field">
                        <label>Contact Address</label>
                        <input type="text" placeholder="Enter contact address">
                        <div class="error-message"></div>
                    </div>

                    <div class="input-field">
                        <label>Password</label>
                        <input type="password" placeholder="Enter password">
                        <div class="error-message"></div>
                    </div>

                    <div class="input-field">
                        <label>Confirm Password</label>
                        <input type="password" placeholder="Confirm password">
                        <div class="error-message"></div>
                    </div>
                </div>

                <button class="nextBtn">
                    <span class="btnText">Next</span>
                    <i class="uil uil-navigator"></i>
                </button>
            </div>
        </div>

        <div class="form second">
            <div class="details address">

                <div class="fields">
                    <div class="input-field">
                        <label for="myInput">Upload the front page of your ID. (1 MB max)</label>

                        <input type="file" name="myInput" accept="image/*" required class="upload">
                        <div class="error-message"></div>
                    </div>

                    <div class="input-field">
                        <label for="myInput">Upload the back page of your ID. (1 MB max)</label>

                        <input type="file" name="myInput" accept="image/*" required class="upload">
                        <div class="error-message"></div>
                    </div>
                </div>

                <div class="buttons">
                    <div class="backBtn">
                        <i class="uil uil-navigator"></i>
                        <span class="btnText">Back</span>
                    </div>

                    <button class="sumbit">
                        <span class="btnText">Submit</span>
                        <div class="spinner"></div>
                        <i class="uil uil-navigator"></i>
                    </button>
                </div>
            </div>
        </div>
    </form>
    <script>
      $(document).ready(function() {
    // CSRF Token setup for AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Form elements
    const form = $('#registrationForm');
    const step1 = $('.form.first');
    const step2 = $('.form.second');
    const nextBtn = $('.nextBtn');
    const backBtn = $('.backBtn');
    const submitBtn = $('.sumbit');
    const spinner = $('.spinner');

    // Step navigation
    let currentStep = 1;

    // Next button click handler
    nextBtn.on('click', function(e) {
        e.preventDefault();

        if (validateStep1()) {
            step1.hide();
            step2.show();
            currentStep = 2;
        }
    });

    // Back button click handler
    backBtn.on('click', function(e) {
        e.preventDefault();
        step2.hide();
        step1.show();
        currentStep = 1;
        clearErrors();
    });

    // Form submission handler
    submitBtn.on('click', function(e) {
        e.preventDefault();

        if (validateStep2()) {
            submitForm();
        }
    });

    // Step 1 validation
    function validateStep1() {
        let isValid = true;
        clearErrors();

        // Required fields validation
        const requiredFields = [
            'first_name', 'last_name', 'phone_number',
            'username', 'email', 'country', 'contact_address',
            'password', 'password_confirmation'
        ];

        requiredFields.forEach(function(field) {
            const input = $(`input[name="${field}"], select[name="${field}"]`);
            if (!input.val() || input.val().trim() === '') {
                showFieldError(input, 'This field is required');
                isValid = false;
            }
        });

        // Email validation
        const email = $('input[name="email"]').val();
        if (email && !isValidEmail(email)) {
            showFieldError($('input[name="email"]'), 'Please enter a valid email address');
            isValid = false;
        }

        // Password validation
        const password = $('input[name="password"]').val();
        const confirmPassword = $('input[name="password_confirmation"]').val();

        if (password && password.length < 8) {
            showFieldError($('input[name="password"]'), 'Password must be at least 8 characters');
            isValid = false;
        }

        if (password !== confirmPassword) {
            showFieldError($('input[name="password_confirmation"]'), 'Passwords do not match');
            isValid = false;
        }

        return isValid;
    }

    // Step 2 validation
    function validateStep2() {
        let isValid = true;
        clearErrors();

        // File upload validation
        const frontImage = $('input[name="front_image"]')[0].files[0];
        const backImage = $('input[name="back_image"]')[0].files[0];

        if (!frontImage) {
            showFieldError($('input[name="front_image"]'), 'Please upload front page of ID');
            isValid = false;
        } else if (!isValidImageFile(frontImage)) {
            showFieldError($('input[name="front_image"]'), 'Please upload a valid image file (JPEG, PNG, JPG)');
            isValid = false;
        } else if (frontImage.size > 2048 * 1024) { // 2MB
            showFieldError($('input[name="front_image"]'), 'File size must be less than 2MB');
            isValid = false;
        }

        if (!backImage) {
            showFieldError($('input[name="back_image"]'), 'Please upload back page of ID');
            isValid = false;
        } else if (!isValidImageFile(backImage)) {
            showFieldError($('input[name="back_image"]'), 'Please upload a valid image file (JPEG, PNG, JPG)');
            isValid = false;
        } else if (backImage.size > 2048 * 1024) { // 2MB
            showFieldError($('input[name="back_image"]'), 'File size must be less than 2MB');
            isValid = false;
        }

        return isValid;
    }

    // Submit form via AJAX
    function submitForm() {
        const formData = new FormData();

        // Add all form fields to FormData
        formData.append('first_name', $('input[name="first_name"]').val());
        formData.append('last_name', $('input[name="last_name"]').val());
        formData.append('email', $('input[name="email"]').val());
        formData.append('phone_number', $('input[name="phone_number"]').val());
        formData.append('username', $('input[name="username"]').val());
        formData.append('password', $('input[name="password"]').val());
        formData.append('password_confirmation', $('input[name="password_confirmation"]').val());
        formData.append('country', $('select[name="country"]').val());
        formData.append('contact_address', $('input[name="contact_address"]').val());

        // Add files
        const frontImage = $('input[name="front_image"]')[0].files[0];
        const backImage = $('input[name="back_image"]')[0].files[0];

        if (frontImage) formData.append('front_image', frontImage);
        if (backImage) formData.append('back_image', backImage);

        // Show spinner and disable button
        showSpinner();
        submitBtn.prop('disabled', true);

        // AJAX request
        $.ajax({
            url: '/register', // Update this to your actual registration route
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                hideSpinner();
                submitBtn.prop('disabled', false);

                if (response.status === 201) {
                    showSuccess(response.message);
                    // Optionally redirect after successful registration
                    // setTimeout(function() {
                    //     window.location.href = '/sign-in';
                    // }, 3000);
                }
            },
            error: function(xhr) {
                hideSpinner();
                submitBtn.prop('disabled', false);

                if (xhr.status === 422) {
                    // Validation errors
                    const errors = xhr.responseJSON.errors;
                    console.log(errors);

                    // Handle field-specific errors
                    handleValidationErrors(errors);

                    // Show general error message or first error message
                    const firstErrorMessage = getFirstErrorMessage(errors);
                    showError(firstErrorMessage || 'Please correct the errors below');

                } else if (xhr.status === 500) {
                    const errorMessage = xhr.responseJSON?.message || 'Registration failed. Please try again.';
                    showError(errorMessage);
                } else {
                    showError('An unexpected error occurred. Please try again.');
                }
            }
        });
    }

    // Helper function to get first error message from validation errors
    function getFirstErrorMessage(errors) {
        for (let field in errors) {
            if (errors[field] && errors[field].length > 0) {
                return errors[field][0];
            }
        }
        return null;
    }

    // Helper functions
    function showSpinner() {
        spinner.show();
        submitBtn.find('.btnText').text('Submitting...');
    }

    function hideSpinner() {
        spinner.hide();
        submitBtn.find('.btnText').text('Submit');
    }

    function showSuccess(message) {
        $('#alert-success').text(message).show();
        $('#alert-error').hide();
        $('html, body').animate({ scrollTop: 0 }, 500);
    }

    function showError(message) {
        $('#alert-error').text(message).show();
        $('#alert-success').hide();
        $('html, body').animate({ scrollTop: 0 }, 500);
    }

    function showFieldError(input, message) {
        const inputField = input.closest('.input-field');
        inputField.addClass('error');
        inputField.find('.error-message').text(message).show();
    }

    function clearErrors() {
        $('.input-field').removeClass('error');
        $('.error-message').hide();
        $('#alert-success, #alert-error').hide();
    }

    function handleValidationErrors(errors) {
        $.each(errors, function(field, messages) {
            const input = $(`input[name="${field}"], select[name="${field}"]`);
            if (input.length) {
                showFieldError(input, messages[0]);
            }
        });

        // If there are errors in step 1, go back to step 1
        const step1Fields = ['first_name', 'last_name', 'email', 'phone_number', 'username', 'password', 'country', 'contact_address'];
        const hasStep1Errors = step1Fields.some(field => errors.hasOwnProperty(field));

        if (hasStep1Errors && currentStep === 2) {
            step2.hide();
            step1.show();
            currentStep = 1;
        }
    }

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function isValidImageFile(file) {
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        return allowedTypes.includes(file.type);
    }

    // Add name attributes to your form inputs if they don't exist
    // Update input names to match Laravel validation
    $('input[placeholder="Enter your First name"]').attr('name', 'first_name');
    $('input[placeholder="Enter your Last name"]').attr('name', 'last_name');
    $('input[placeholder="Enter phone number"]').attr('name', 'phone_number');
    $('input[placeholder="Enter username"]').attr('name', 'username');
    $('input[placeholder="Enter your email"]').attr('name', 'email');
    $('select[required]').attr('name', 'country');
    $('input[placeholder="Enter contact address"]').attr('name', 'contact_address');
    $('input[placeholder="Enter password"]').attr('name', 'password');
    $('input[placeholder="Confirm password"]').attr('name', 'password_confirmation');
    $('input[accept="image/*"]').eq(0).attr('name', 'front_image');
    $('input[accept="image/*"]').eq(1).attr('name', 'back_image');

    // Add error message divs if they don't exist
    $('.input-field').each(function() {
        if ($(this).find('.error-message').length === 0) {
            $(this).append('<div class="error-message"></div>');
        }
    });
});
    </script>
@endsection
