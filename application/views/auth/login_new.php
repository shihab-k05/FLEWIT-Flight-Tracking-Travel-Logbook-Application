<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta charset="utf-8" />
    <link rel="stylesheet" href="<?php echo base_url()?>assets/css/desktop/globals.css" />
    <link rel="stylesheet" href="<?php echo base_url()?>assets/css/desktop/styleguide.css" />
    <link rel="stylesheet" href="<?php echo base_url()?>assets/css/desktop/login_style.css" />
</head>

<body>
    <div class="sign-in" data-model-id="2235:264297">
        <div class="center_item">
        <img class="frame" src="<?php echo base_url()?>assets/img/frame-37349.svg" />
        <div class="div">
            <div class="paragraph">Welcome back, Aviator.</div>
            <p class="text-wrapper">
                Your personal flight logbook is waiting. Track routes, earn badges, and explore your aviation story.
            </p>
        </div>
        <div class="group-wrapper">
            <div class="group">
                <img class="img" src="<?php echo base_url()?>assets/img/group-1.png" />
                <div class="group-2">
                    <img class="ellipse" src="<?php echo base_url()?>assets/img/ellipse-129.svg" />
                    <div class="icon-ionicons-filled-wrapper">
                        <img class="icon-ionicons-filled"
                            src="<?php echo base_url()?>assets/img/icon-ionicons-filled-airplane-1.png" />
                    </div>
                </div>
            </div>
        </div>
        <div class="frame-2">
            <div class="frame-3">
                <div class="frame-4">
                    <div class="paragraph">Sign In</div>
                    <p class="text-wrapper">Enter your credentials to access your logbook</p>
                </div>
                <form id="loginForm" method="post">
                    <div class="frame-3">
                        <div class="input-fields">
                            <div class="frame-5">
                                <div class="af-row">
                                    <div class="fl-field">
                                        <input type="text" name="email" id="userinput" placeholder=" " required
                                            autocomplete="off">
                                        <label class="_label">Username or Email Address <span class="req">*</span></label>
                                        <div class="error_message" style="display:none";>Your username may be missing, invalid or incomplete.</div>
                                    </div>
                                </div>


                                <div class="af-row">
                                    <div class="fl-field password-wrapper">
                                        <input type="password" name="password" id="flightNoInput" placeholder=" "
                                            required autocomplete="off">
                                        <label class="_label">Password <span class="req">*</span></label>

                                        <div class="password-toggle" id="passwordToggle">
                                            <svg class="eye-icon" xmlns="http://www.w3.org/2000/svg" width="24"
                                                height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M4.5 8C7.5 14.5 16.5 14.5 19.5 8"
                                                    stroke="url(#paint0_linear_2235_284324)" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M16.8164 11.3184L19.5002 15.0009"
                                                    stroke="url(#paint1_linear_2235_284324)" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M12 12.875V16.5" stroke="url(#paint2_linear_2235_284324)"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M7.18383 11.3184L4.5 15.0009"
                                                    stroke="url(#paint3_linear_2235_284324)" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <defs>
                                                    <linearGradient id="paint0_linear_2235_284324" x1="5.13852"
                                                        y1="5.71254" x2="14.6563" y2="25.3461"
                                                        gradientUnits="userSpaceOnUse">
                                                        <stop offset="0.04" stop-color="#0071CE" stop-opacity="0.8" />
                                                        <stop offset="0.3" stop-color="#005AB6" />
                                                        <stop offset="0.57" stop-color="#062F87" />
                                                    </linearGradient>
                                                    <linearGradient id="paint1_linear_2235_284324" x1="16.9306"
                                                        y1="9.59045" x2="24.1552" y2="13.1204"
                                                        gradientUnits="userSpaceOnUse">
                                                        <stop offset="0.04" stop-color="#0071CE" stop-opacity="0.8" />
                                                        <stop offset="0.3" stop-color="#005AB6" />
                                                        <stop offset="0.57" stop-color="#062F87" />
                                                    </linearGradient>
                                                    <linearGradient id="paint2_linear_2235_284324" x1="12.0426"
                                                        y1="11.1741" x2="15.2668" y2="11.7704"
                                                        gradientUnits="userSpaceOnUse">
                                                        <stop offset="0.04" stop-color="#0071CE" stop-opacity="0.8" />
                                                        <stop offset="0.3" stop-color="#005AB6" />
                                                        <stop offset="0.57" stop-color="#062F87" />
                                                    </linearGradient>
                                                    <linearGradient id="paint3_linear_2235_284324" x1="4.61424"
                                                        y1="9.59045" x2="11.8389" y2="13.1204"
                                                        gradientUnits="userSpaceOnUse">
                                                        <stop offset="0.04" stop-color="#0071CE" stop-opacity="0.8" />
                                                        <stop offset="0.3" stop-color="#005AB6" />
                                                        <stop offset="0.57" stop-color="#062F87" />
                                                    </linearGradient>
                                                </defs>
                                            </svg>

                                            <svg class="eye-off-icon" style="display:none;" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M4.5 12.5C7.5 6 16.5 6 19.5 12.5"
                                                    stroke="url(#paint0_linear_2235_255265)" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path
                                                    d="M12 16C10.8954 16 10 15.1046 10 14C10 12.8954 10.8954 12 12 12C13.1046 12 14 12.8954 14 14C14 15.1046 13.1046 16 12 16Z"
                                                    stroke="url(#paint1_linear_2235_255265)" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <defs>
                                                    <linearGradient id="paint0_linear_2235_255265" x1="5.13852"
                                                        y1="5.33754" x2="14.6563" y2="24.9711"
                                                        gradientUnits="userSpaceOnUse">
                                                        <stop offset="0.04" stop-color="#0071CE" stop-opacity="0.8" />
                                                        <stop offset="0.3" stop-color="#005AB6" />
                                                        <stop offset="0.57" stop-color="#062F87" />
                                                    </linearGradient>
                                                    <linearGradient id="paint1_linear_2235_255265" x1="10.1703"
                                                        y1="10.1231" x2="19.3725" y2="16.2924"
                                                        gradientUnits="userSpaceOnUse">
                                                        <stop offset="0.04" stop-color="#0071CE" stop-opacity="0.8" />
                                                        <stop offset="0.3" stop-color="#005AB6" />
                                                        <stop offset="0.57" stop-color="#062F87" />
                                                    </linearGradient>
                                                </defs>
                                            </svg>

                                        </div>
                                        <div class="error_message" style="display:none";>Your username may be missing, invalid or incomplete.</div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="frame-8">
                        <div class="primary-button-wrapper">
                            <div class="primary-button" id="submit_buttom">
                                <div class="button-text">Sign In</div>
                            </div>
                        </div>
                        <div class="">
                          <div class="forgot-button-text">
                            <div class="forgot-button-text">Forgot Password?</div>
                          </div>
                        </div>
                        <div class="">
                          <div class="no-account">
                            <div>Don't have an account? <span class="account-create"><a href="<?php echo base_url()?>auth/register">Create an Account</a></span></div>
                          </div>
                        </div>
                    </div>
                    
                </form>
            </div>
            <div class="frame-9">
                <img class="line" src="<?php echo base_url()?>assets/img/line-3.svg" />
                <div class="text-wrapper-4">or</div>
                <img class="line" src="<?php echo base_url()?>assets/img/line-3.svg" />
            </div>
            
            <div class="text-google-basic">
            <?php if (version_compare(PHP_VERSION, '8.1.0', '>=')): ?>
             <a href="<?= base_url('auth/google_login') ?>" >
                
                <div class="text-wrapper-5"><img class="google" src="<?php echo base_url()?>assets/img/google.svg" style="margin-right :12px"/> Sign up with Google</div>
                </a>
                <?php else: ?>
                <a href="#" >
                <div class="text-wrapper-5"><img class="google" src="<?php echo base_url()?>assets/img/google.svg" style="margin-right :12px"/> Sign up with Google Unavailable</div>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
        <footer class="footer">
            <div class="frame-10">
                <div class="frame-11">
                    <img class="layer" src="<?php echo base_url()?>assets/img/layer-1.png" />
                    <div class="frame-12">
                        <div class="text-wrapper-6">Help/Support</div>
                        <div class="text-wrapper-6">FAQs</div>
                        <div class="text-wrapper-6">Privacy Policy</div>
                        <div class="text-wrapper-6">Terms &amp; Conditions</div>
                    </div>
                </div>
                <div class="frame-13">
                  <p class="p">Follow us on social media</p>
                  <img class="frame-14" src="<?php echo base_url()?>assets/img/frame-1686562732.svg" />
                </div>
              </div>
              <img class="map" src="<?php echo base_url()?>assets/img/map.png" />
            </footer>
          </div>
    </body>
        
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.1/dist/sweetalert2.all.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('passwordToggle');
    const passwordInput = document.getElementById('flightNoInput');
    const eyeIcon = toggleBtn.querySelector('.eye-icon');
    const eyeOffIcon = toggleBtn.querySelector('.eye-off-icon');

    toggleBtn.addEventListener('click', function() {
        // Toggle the type attribute
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);

        // Toggle the icons
        if (type === 'password') {
            eyeIcon.style.display = 'block';
            eyeOffIcon.style.display = 'none';
        } else {
            eyeIcon.style.display = 'none';
            eyeOffIcon.style.display = 'block';
        }
    });
});

    // Login form submit
    $('#submit_buttom').on("click", function (e) {
        e.preventDefault();
        var username = $("#userinput").val();
        var password = $("#flightNoInput").val();

        $.ajax({
            url: '<?= site_url("Auth/login") ?>',
            type: 'POST',
            data: { "email": username, "password": password, "ajax": 1},
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Welcome back! ✈️',
                        text: res.message || 'Login successful.',
                        confirmButtonColor: '#1a3faa',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        allowOutsideClick: false
                    }).then(() => { window.location.href = res.redirect; });
                } else {
                  $(".af-row").addClass("fl-field_error");
                  $(".af-row").removeClass("af-row");
                  $("._label").css("color", "#C70101");
                  $(".error_message").show();


                    // Swal.fire({
                    //     icon: 'error',
                    //     title: 'Login Failed',
                    //     text: res.message || 'Invalid credentials.',
                    //     confirmButtonColor: '#ef4444',
                    //     confirmButtonText: 'Try Again'
                    // });
                    // btn.prop('disabled', false).text('Sign In');
                }
            },
            error: function () {
                Swal.fire({ icon: 'error', title: 'Something went wrong', text: 'Please try again.', confirmButtonColor: '#ef4444' });
                btn.prop('disabled', false).text('Sign In');
            }
        });
    });
</script>

</html>