<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta charset="utf-8" />
    <link rel="stylesheet" href="<?php echo base_url()?>assets/css/desktop/globals.css" />
    <link rel="stylesheet" href="<?php echo base_url()?>assets/css/desktop/styleguide.css" />
    <link rel="stylesheet" href="<?php echo base_url()?>assets/css/desktop/register_style.css" />
    <style>
      /* Icon base */
    .rule-icon {
        width: 18px;
        height: 18px;
        flex-shrink: 0;

        background-size: contain;
        background-repeat: no-repeat;
        background-position: center;

        /* Default icon */
        background-image: url("<?php echo base_url()?>assets/icons/cross-pass-icon.svg");
        transition: all 0.2s ease;
    }

    .checkbox.valid .rule-icon {
          background-image: url("<?php echo base_url()?>assets/icons/correct-icon.svg");
      }
      
      /* Optional text color change */
      .checkbox.valid p {
          color: #0071CE;
          font-weight: 600;
      }


      .bottom-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.4);
    display: flex;
    align-items: flex-end; /* bottom */
    justify-content: center;
    z-index: 9999;

    opacity: 0;
    pointer-events: none;
    transition: 0.3s;
}



.bottom-modal-overlay.active {
    opacity: 1;
    pointer-events: auto;
}

.bottom-modal {
        display: flex;
    width: 576px;
    height: 630px;
    padding: 24px 0 48px 0;
    flex-direction: column;
    gap: 24px;

    border-radius: 20px 20px 0 0;
background: var(--Tints-Blue-2, #FAFCFE);
}

.bottom-modal-overlay.active .bottom-modal {
    transform: translateY(0);
}

.bottom-modal-header {
    display: flex;
    text-align: left;
    font-weight: 600;
    margin-bottom: 10px;
}

.bottom-modal-body {
    max-height: 300px;
    overflow-y: auto;
    font-size: 14px;
}

.bottom-modal-footer {
    margin-top: 10px;
    text-align: right;
}

.bottom-modal-footer button {
    background: #0071CE;
    color: #fff;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
}

/* clickable text */
.link {
    color: #0071CE;
    cursor: pointer;
    text-decoration: underline;
}
    </style>
</head>

<body>
  <style>
    .terms_condition{
      display: flex;
      justify-content: space-between;
      text-align: left;
      font-family: var(--font-family-body, "DM Sans");
      font-size: var(--font-size-lg, 20px);
      font-style: normal;
      font-weight: 600;
      line-height: 120%; 
      letter-spacing: 0.4px;
      background: var(--Core-Skyline-Gradient, linear-gradient(124deg, rgba(0, 113, 206, 0.80) -8.3%, #005AB6 43.6%, #062F87 97.5%));
      background-clip: text;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 24px;
    }

    .modal-body{
      height: 558px;
      width: 576px;
      
      margin-top: 24px;
    }

    .summary{
      color: var(--Core-Jet-Black, #26262A);
      
      /* body/md-bold */
      font-family: var(--font-family-body, "DM Sans");
      font-size: var(--font-size-sm, 16px);
      font-style: normal;
      font-weight: 600;
      line-height: 120%; /* 19.2px */
      letter-spacing: 0.32px;
      margin-bottom: 16px;
    }

    .terms-data{
      color: var(--Neutrals-Panel-Gray, #626262);
      overflow-y: scroll;
      height: 446px;
      /* body/xs-bold */
      font-family: var(--font-family-body, "DM Sans");
      font-size: var(--font-size-xs, 12px);
      font-style: normal;
      font-weight: 600;
      line-height: 120%;
      letter-spacing: 0.24px;
      padding-right: 24px;
    }

    .line{
      width: 576px;
      height: 1px;
      background: #EFEFF0;
    }

    /* Scrollbar width */
      ::-webkit-scrollbar {
        width: 8px;
      }

      /* Track (background area) */
      ::-webkit-scrollbar-track {
        background: #f1f1f1; /* optional */
        border-radius: 4px;
      }

      /* Scrollbar thumb (the moving part) */
      ::-webkit-scrollbar-thumb {
        border-radius: 4px;
        background: linear-gradient(
          124deg,
          rgba(0, 113, 206, 0.80) -8.3%,
          #005AB6 43.6%,
          #062F87 97.5%
        );
      }

      /* Optional: hover effect */
      ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(
          124deg,
          rgba(0, 113, 206, 1) -8.3%,
          #005AB6 43.6%,
          #062F87 97.5%
        );
      }

      .controller_message {
          padding: 10px 14px;
          border-radius: 6px;
          margin-bottom: 12px;
          font-size: 13px;
      }

      .controller_message.success {
          background: #e6f9f0;
          color: #0f9d58;
      }

      .controller_message.error {
          background: #fdecea;
          color: #d93025;
      }
    </style>
<div class="bottom-modal-overlay" id="termsModal">
    <div class="bottom-modal">
        <div>
          <div class="terms_condition" style="padding:0 32px 0 32px;">
            <div>Terms Of Services</div>
            <div>
               <img src="<?php echo base_url()?>assets/img/model_close.svg" onclick="closeBottomModal()">
            </div>
          </div>
          <div class="line">

          </div>
            <!-- <button onclick="closeBottomModal()">✕</button> -->
      <div class="modal-body" style="padding:0 32px 32px 32px;">
        <div class="summary">
          Summary of our Terms
        </div>
        <div class="terms-data">
          <p> These Terms of Service (“Terms”) are part of the User Agreement – a legally binding contract governing your relationship with X. You should read these Terms in full, but here are a few key things you should take away:</p><br>
          <p>You will see advertising on the platform: In exchange for accessing the Services, X and our third-party providers and partners may display advertising to you.</p><br>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
          <p>You will see advertising on the platform: In exchange for accessing the Services, X and our third-party providers and partners may display advertising to you.</p><br>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
          <p>You will see advertising on the platform: In exchange for accessing the Services, X and our third-party providers and partners may display advertising to you.</p><br>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
          <p>You will see advertising on the platform: In exchange for accessing the Services, X and our third-party providers and partners may display advertising to you.</p><br>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
          <p>You will see advertising on the platform: In exchange for accessing the Services, X and our third-party providers and partners may display advertising to you.</p><br>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
          <p>You will see advertising on the platform: In exchange for accessing the Services, X and our third-party providers and partners may display advertising to you.</p><br>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
          <p>You will see advertising on the platform: In exchange for accessing the Services, X and our third-party providers and partners may display advertising to you.</p><br>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
        </div>

      </div>

      </div>
    </div>
</div>

<div class="bottom-modal-overlay" id="privacyModal">
    <div class="bottom-modal">
        <div>
          <div class="terms_condition" style="padding:0 32px 0 32px;">
            <div>Privacy Policy</div>
            <div>
               <img src="<?php echo base_url()?>assets/img/model_close.svg" onclick="closeprivacyModal()">
            </div>
          </div>
          <div class="line">

          </div>
      <div class="modal-body" style="padding:0 32px 32px 32px;">
        <div class="summary">
          Summary of our Privacy Policy
        </div>
        <div class="terms-data">
          <p> These Terms of Service (“Terms”) are part of the User Agreement – a legally binding contract governing your relationship with X. You should read these Terms in full, but here are a few key things you should take away:</p><br>
          <p>You will see advertising on the platform: In exchange for accessing the Services, X and our third-party providers and partners may display advertising to you.</p><br>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
          <p>You will see advertising on the platform: In exchange for accessing the Services, X and our third-party providers and partners may display advertising to you.</p><br>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
          <p>You will see advertising on the platform: In exchange for accessing the Services, X and our third-party providers and partners may display advertising to you.</p><br>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
          <p>You will see advertising on the platform: In exchange for accessing the Services, X and our third-party providers and partners may display advertising to you.</p><br>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
          <p>You will see advertising on the platform: In exchange for accessing the Services, X and our third-party providers and partners may display advertising to you.</p><br>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
          <p>You will see advertising on the platform: In exchange for accessing the Services, X and our third-party providers and partners may display advertising to you.</p><br>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
          <p>You will see advertising on the platform: In exchange for accessing the Services, X and our third-party providers and partners may display advertising to you.</p><br>
          <p>When posting Content and otherwise using the Services, you must comply with this User Agreement and Applicable Law: You are responsible for your use of the Services and your Content. You must comply with the User Agreement, including all applicable policies and rules, and all applicable laws.</p>
        </div>

      </div>

      </div>
    </div>
</div>

    <div class="registration" data-model-id="2198:267050">
      <div class="center_item">
        
        <img class="frame-4" src="<?php echo base_url()?>assets/img/frame-37349.svg" />
        <div class="frame-5">
            <div class="paragraph">Insert tagline here</div>
            <p class="paragraph-2">
                Join thousands of aviation enthusiasts tracking flights, earning badges, and exploring the world.
            </p>
        </div>
        <div class="group-wrapper">
            <div class="group">
                <img class="group-2" src="<?php echo base_url()?>assets/img/group-1.png" />
                <div class="group-3">
                    <img class="ellipse" src="<?php echo base_url()?>assets/img/ellipse-129.svg" />
                    <div class="icon-ionicons-filled-wrapper">
                        <img class="icon-ionicons-filled"
                            src="<?php echo base_url()?>assets/img/icon-ionicons-filled-airplane-1.png" />
                    </div>
                </div>
            </div>
        </div>
        <div class="frame-6">
            <div class="frame-7">
                <div class="frame-8">
                    <div class="paragraph">Create an Account</div>
                    <p class="paragraph-2">Join FLEWIT — it&#39;s free, always.</p>
                </div>
                <form id="registerForm" action="<?= base_url('auth/register') ?>" method="POST">
                  <input type="hidden" name="ajax" value="1">
                  <div class="frame-7">
                  
                    <!-- First & Last Name -->
                    <div class="af-row">
                        <div class="fl-field_half">
                            <input type="text" name="first_name" placeholder=" " required>
                            <label class="_label">First Name <span class="req">*</span></label>
                            <div class="error_message" style="display:none;">First name is required</div>
                        </div>

                        <div class="fl-field_half">
                            <input type="text" name="last_name" placeholder=" " required>
                            <label class="_label">Last Name <span class="req">*</span></label>
                            <div class="error_message" style="display:none;">Last name is required</div>
                        </div>
                    </div>

                    <!-- Username -->
                    <div class="af-row">
                        <div class="fl-field" id="username_field">
                            <input type="text" name="username" placeholder=" " required>
                            <label class="_label" id="username_label">Username <span class="req">*</span></label>
                            <div class="error_message" style="display:none;">Username is required</div>
                            <div id="controller_message_username" class="error_message" style="display: none";>Username</div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="af-row">
                        <div class="fl-field" id="email_field">
                            <input type="email" name="email" placeholder=" " required>
                            <label class="_label" id="email_label">Email Address <span class="req">*</span></label>
                            <div class="error_message" style="display:none;">Valid email required</div>
                            <div id="controller_message_email" class="error_message" style="display: none">Email</div>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="af-row">
                        <div class="fl-field password-wrapper">
                            <input type="password" name="password" placeholder=" " required>
                            <label class="_label">Password <span class="req">*</span></label>

                            <div class="password-toggle">
                                <svg class="eye-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none">
                                    <path d="M4.5 8C7.5 14.5 16.5 14.5 19.5 8" stroke="url(#paint0_linear_2235_284324)"
                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M16.8164 11.3184L19.5002 15.0009" stroke="url(#paint1_linear_2235_284324)"
                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M12 12.875V16.5" stroke="url(#paint2_linear_2235_284324)"
                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M7.18383 11.3184L4.5 15.0009" stroke="url(#paint3_linear_2235_284324)"
                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <defs>
                                        <linearGradient id="paint0_linear_2235_284324" x1="5.13852" y1="5.71254"
                                            x2="14.6563" y2="25.3461" gradientUnits="userSpaceOnUse">
                                            <stop offset="0.04" stop-color="#0071CE" stop-opacity="0.8" />
                                            <stop offset="0.3" stop-color="#005AB6" />
                                            <stop offset="0.57" stop-color="#062F87" />
                                        </linearGradient>
                                        <linearGradient id="paint1_linear_2235_284324" x1="16.9306" y1="9.59045"
                                            x2="24.1552" y2="13.1204" gradientUnits="userSpaceOnUse">
                                            <stop offset="0.04" stop-color="#0071CE" stop-opacity="0.8" />
                                            <stop offset="0.3" stop-color="#005AB6" />
                                            <stop offset="0.57" stop-color="#062F87" />
                                        </linearGradient>
                                        <linearGradient id="paint2_linear_2235_284324" x1="12.0426" y1="11.1741"
                                            x2="15.2668" y2="11.7704" gradientUnits="userSpaceOnUse">
                                            <stop offset="0.04" stop-color="#0071CE" stop-opacity="0.8" />
                                            <stop offset="0.3" stop-color="#005AB6" />
                                            <stop offset="0.57" stop-color="#062F87" />
                                        </linearGradient>
                                        <linearGradient id="paint3_linear_2235_284324" x1="4.61424" y1="9.59045"
                                            x2="11.8389" y2="13.1204" gradientUnits="userSpaceOnUse">
                                            <stop offset="0.04" stop-color="#0071CE" stop-opacity="0.8" />
                                            <stop offset="0.3" stop-color="#005AB6" />
                                            <stop offset="0.57" stop-color="#062F87" />
                                        </linearGradient>
                                    </defs>
                                </svg>

                                <svg class="eye-off-icon" style="display:none;" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4.5 12.5C7.5 6 16.5 6 19.5 12.5" stroke="url(#paint0_linear_2235_255265)"
                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path
                                        d="M12 16C10.8954 16 10 15.1046 10 14C10 12.8954 10.8954 12 12 12C13.1046 12 14 12.8954 14 14C14 15.1046 13.1046 16 12 16Z"
                                        stroke="url(#paint1_linear_2235_255265)" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <defs>
                                        <linearGradient id="paint0_linear_2235_255265" x1="5.13852" y1="5.33754"
                                            x2="14.6563" y2="24.9711" gradientUnits="userSpaceOnUse">
                                            <stop offset="0.04" stop-color="#0071CE" stop-opacity="0.8" />
                                            <stop offset="0.3" stop-color="#005AB6" />
                                            <stop offset="0.57" stop-color="#062F87" />
                                        </linearGradient>
                                        <linearGradient id="paint1_linear_2235_255265" x1="10.1703" y1="10.1231"
                                            x2="19.3725" y2="16.2924" gradientUnits="userSpaceOnUse">
                                            <stop offset="0.04" stop-color="#0071CE" stop-opacity="0.8" />
                                            <stop offset="0.3" stop-color="#005AB6" />
                                            <stop offset="0.57" stop-color="#062F87" />
                                        </linearGradient>
                                    </defs>
                                </svg>

                            </div>

                            <div class="error_message" style="display:none;">Password is invalid</div>
                        </div>
                    </div>

                    <div class="frame-14">

                        <div class="checkbox" id="rule-length">
                            <span class="rule-icon"></span>
                            <p class="paragraph-3">Be at least 8 characters long</p>
                        </div>

                        <div class="checkbox" id="rule-uppercase">
                            <span class="rule-icon"></span>
                            <p class="paragraph-3">Include one uppercase letter (A–Z)</p>
                        </div>

                        <div class="checkbox" id="rule-lowercase">
                            <span class="rule-icon"></span>
                            <p class="paragraph-3">Include one lowercase letter (a–z)</p>
                        </div>

                        <div class="checkbox" id="rule-number">
                            <span class="rule-icon"></span>
                            <p class="paragraph-3">Include one number (0–9)</p>
                        </div>

                        <div class="checkbox" id="rule-special">
                            <span class="rule-icon"></span>
                            <p class="paragraph-3">Include one special character (! @ # $ % ^ & *)</p>
                        </div>

                        <div class="checkbox" id="rule-notmatch">
                            <span class="rule-icon"></span>
                            <p class="paragraph-3">Not match your current password</p>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="af-row">
                        <div class="fl-field password-wrapper">
                            <input type="password" name="confirm_password" placeholder=" " required>
                            <label class="_label">Confirm Password <span class="req">*</span></label>

                            <div class="password-toggle">
                                <svg class="eye-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none">
                                    <path d="M4.5 8C7.5 14.5 16.5 14.5 19.5 8" stroke="url(#paint0_linear_2235_284324)"
                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M16.8164 11.3184L19.5002 15.0009" stroke="url(#paint1_linear_2235_284324)"
                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M12 12.875V16.5" stroke="url(#paint2_linear_2235_284324)"
                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M7.18383 11.3184L4.5 15.0009" stroke="url(#paint3_linear_2235_284324)"
                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <defs>
                                        <linearGradient id="paint0_linear_2235_284324" x1="5.13852" y1="5.71254"
                                            x2="14.6563" y2="25.3461" gradientUnits="userSpaceOnUse">
                                            <stop offset="0.04" stop-color="#0071CE" stop-opacity="0.8" />
                                            <stop offset="0.3" stop-color="#005AB6" />
                                            <stop offset="0.57" stop-color="#062F87" />
                                        </linearGradient>
                                        <linearGradient id="paint1_linear_2235_284324" x1="16.9306" y1="9.59045"
                                            x2="24.1552" y2="13.1204" gradientUnits="userSpaceOnUse">
                                            <stop offset="0.04" stop-color="#0071CE" stop-opacity="0.8" />
                                            <stop offset="0.3" stop-color="#005AB6" />
                                            <stop offset="0.57" stop-color="#062F87" />
                                        </linearGradient>
                                        <linearGradient id="paint2_linear_2235_284324" x1="12.0426" y1="11.1741"
                                            x2="15.2668" y2="11.7704" gradientUnits="userSpaceOnUse">
                                            <stop offset="0.04" stop-color="#0071CE" stop-opacity="0.8" />
                                            <stop offset="0.3" stop-color="#005AB6" />
                                            <stop offset="0.57" stop-color="#062F87" />
                                        </linearGradient>
                                        <linearGradient id="paint3_linear_2235_284324" x1="4.61424" y1="9.59045"
                                            x2="11.8389" y2="13.1204" gradientUnits="userSpaceOnUse">
                                            <stop offset="0.04" stop-color="#0071CE" stop-opacity="0.8" />
                                            <stop offset="0.3" stop-color="#005AB6" />
                                            <stop offset="0.57" stop-color="#062F87" />
                                        </linearGradient>
                                    </defs>
                                </svg>

                                <svg class="eye-off-icon" style="display:none;" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4.5 12.5C7.5 6 16.5 6 19.5 12.5" stroke="url(#paint0_linear_2235_255265)"
                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path
                                        d="M12 16C10.8954 16 10 15.1046 10 14C10 12.8954 10.8954 12 12 12C13.1046 12 14 12.8954 14 14C14 15.1046 13.1046 16 12 16Z"
                                        stroke="url(#paint1_linear_2235_255265)" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <defs>
                                        <linearGradient id="paint0_linear_2235_255265" x1="5.13852" y1="5.33754"
                                            x2="14.6563" y2="24.9711" gradientUnits="userSpaceOnUse">
                                            <stop offset="0.04" stop-color="#0071CE" stop-opacity="0.8" />
                                            <stop offset="0.3" stop-color="#005AB6" />
                                            <stop offset="0.57" stop-color="#062F87" />
                                        </linearGradient>
                                        <linearGradient id="paint1_linear_2235_255265" x1="10.1703" y1="10.1231"
                                            x2="19.3725" y2="16.2924" gradientUnits="userSpaceOnUse">
                                            <stop offset="0.04" stop-color="#0071CE" stop-opacity="0.8" />
                                            <stop offset="0.3" stop-color="#005AB6" />
                                            <stop offset="0.57" stop-color="#062F87" />
                                        </linearGradient>
                                    </defs>
                                </svg>

                            </div>

                            <div class="error_message" style="display:none;">Passwords do not match</div>
                        </div>
                    </div>

                    <div style="margin-top:22px;" class="confirmation">
                        <label class="checkbox">
                            <div class="frame-15">
                                <input type="checkbox">
                            </div>
                            <p class="newsletter">I would like to join the newsletter.</p>
                        </label>
                    </div>
                    
                    <div class="privacy-policy">
                        <label class="checkbox">
                            <div class="frame-15">
                                <input type="checkbox">
                            </div>
                            <p class="paragraph-3">I accept the <span class="link" id="openTerms">Terms of Service</span> and <span class="link" id="openPrivacy">Privacy Policy</span>.</p>
                        </label>
                    </div>
                </div>
                <div class="frame-19">
                  <div class="controller_message" style="display: none;">

                  </div>
                  <div class="primary-button-wrapper">
                    <button type="submit" class="primary-button" id="submit_registration">
                        <div class="button-text">Create Account</div>
                    </button>
                  </div>
                </div>
              </form>
                <div class="frame-19">
                    <div class="frame-20">
                      <div class="have-account">
                        <div>Already have an account? <span class="account-login"><a href="<?php echo base_url()?>auth/login">Sign In</a></span></div>
                      </div>
                    </div>
                </div>
            </div>
            <div class="frame-20">
                <img class="line" src="<?php echo base_url()?>assets/img/line-3.svg" />
                <div class="text-wrapper-4">or</div>
                <img class="line" src="<?php echo base_url()?>assets/img/line-3.svg" />
            </div>
                                                                                  
                    
            <div class="text-google-basic">
                <?php if (version_compare(PHP_VERSION, '8.1.0', '>=')): ?>
                  <a href="<?= base_url('auth/google_login') ?>" class="btn-google">
                
                <div class="text-wrapper-5"><img class="google" src="<?php echo base_url()?>assets/img/google.svg" style="margin-right:12px"/> Sign up with Google</div>
             </a>
                <?php else: ?>
                  <div class="text-wrapper-5"><img class="google" src="<?php echo base_url()?>assets/img/google.svg" style="margin-right:12px"/> Sign up with Google Unavailable</div>
               <?php endif; ?>
                                                                                  </div>
        </div>
        </div>
        


        <footer class="footer">
            <div class="frame">
                <div class="div">
                    <img class="layer" src="<?php echo base_url()?>assets/img/layer-1.png" />
                    <div class="frame-2">
                        <div class="text-wrapper">Help/Support</div>
                        <div class="text-wrapper">FAQs</div>
                        <div class="text-wrapper">Privacy Policy</div>
                        <div class="text-wrapper">Terms &amp; Conditions</div>
                    </div>
                </div>
                <div class="frame-3">
                    <p class="p">Follow us on social media</p>
                    <img class="img" src="<?php echo base_url()?>assets/img/frame-1686562732.svg" />
                </div>
            </div>
            <img class="map" src="<?php echo base_url()?>assets/img/map.png" />
        </footer>
    </div>
</body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Open modal when checkbox clicked
$('#termsCheckbox').on('click', function (e) {
    if (!this.checked) {
        e.preventDefault(); // prevent direct checking
        $('#termsModal').addClass('active');
    }
});

// Also open when clicking text links
$('#openTerms').on('click', function () {
    $('#termsModal').addClass('active');
});

$('#openPrivacy').on('click', function () {
    $('#privacyModal').addClass('active');
});

// Close modal
function closeBottomModal() {
    $('#termsModal').removeClass('active');
}

function closeprivacyModal() {
    $('#privacyModal').removeClass('active');
}



// 👁️ Toggle Password
$(document).on('click', '.password-toggle', function () {

    let wrapper = $(this).closest('.password-wrapper');
    let input = wrapper.find('input');
    let eye = $(this).find('.eye-icon');
    let eyeOff = $(this).find('.eye-off-icon');

    if (input.attr('type') === 'password') {
        input.attr('type', 'text');
        eye.hide();
        eyeOff.show();
    } else {
        input.attr('type', 'password');
        eye.show();
        eyeOff.hide();
    }
});


// ✅ ELEMENTS
const passwordInput = document.querySelector('input[name="password"]');
const confirmPasswordInput = document.querySelector('input[name="confirm_password"]');
const currentPasswordInput = document.querySelector('input[name="current_password"]'); // optional
const form = document.getElementById('registerForm');


// ✅ LIVE PASSWORD RULES
passwordInput.addEventListener('input', function () {
    const password = this.value;
    const currentPassword = currentPasswordInput ? currentPasswordInput.value : "";

    toggleRule('rule-length', password.length >= 8);
    toggleRule('rule-uppercase', /[A-Z]/.test(password));
    toggleRule('rule-lowercase', /[a-z]/.test(password));
    toggleRule('rule-number', /[0-9]/.test(password));
    toggleRule('rule-special', /[!@#$%^&*]/.test(password));
    toggleRule('rule-notmatch', password && password !== currentPassword);
});


// ✅ TOGGLE RULE UI
function toggleRule(id, isValid) {
    const el = document.getElementById(id);
    if (!el) return;

    el.classList.toggle('valid', isValid);
}


// ✅ FORM SUBMIT VALIDATION
form.addEventListener('submit', function (e) {

    const password = passwordInput.value;
    const confirmPassword = confirmPasswordInput.value;

    const isPasswordValid =
        password.length >= 8 &&
        /[A-Z]/.test(password) &&
        /[a-z]/.test(password) &&
        /[0-9]/.test(password) &&
        /[!@#$%^&*]/.test(password);

    const isConfirmMatch = password === confirmPassword;

    // RESET
    resetField(passwordInput);
    resetField(confirmPasswordInput);

    let hasError = false;

    if (!isPasswordValid) {
        applyError(passwordInput);
        hasError = true;
    }

    if (!isConfirmMatch) {
        applyError(confirmPasswordInput);
        hasError = true;
    }

    if (hasError) {
        e.preventDefault();
    }
});

// ✅ AJAX SUBMIT (DO NOT MODIFY YOUR EXISTING VALIDATION)
$('#registerForm').on('submit', function (e) {

    // If already prevented by your validation → stop here
    if (e.isDefaultPrevented()) return;
     $("#controller_message_username").show();
     $("#controller_message_username").html("");
     $("#username_field").addClass("af-row");
     $("#username_field").removeClass("fl-field_error");
    $("#username_label").css("color", "");
    
    $("#controller_message_email").show();
     $("#controller_message_email").html("");

     $("#email_field").addClass("af-row");
     $("#email_field").removeClass("fl-field_error");
    $("#email_label").css("color", "");
     

    e.preventDefault(); // stop normal submit

    let form = $(this);
    let messageBox = $('.controller_message');

    $.ajax({
        url: form.attr('action'), // auth/register
        type: "POST",
        data: form.serialize(),
        dataType: "json",

        success: function (res) {

            // Show message box
            messageBox.show();

            if (res.status === 'success') {

                messageBox
                    .removeClass('error')
                    .addClass('success')
                    .html(res.message);

                // ⏳ Redirect after 2 sec
                setTimeout(function () {
                    window.location.href = res.redirect;
                }, 2000);

            } else {
                if(res.message=="Username already taken.")
                {
                  $("#controller_message_username").show();
                  $("#controller_message_username").html(res.message);

                  $("#username_field").addClass("fl-field_error");
                  $("#username_field").removeClass("af-row");
                  $("#username_label").css("color", "#C70101");
                }
                if(res.message=="Email already registered.")
                {
                  $("#controller_message_email").show();
                  $("#controller_message_email").html(res.message);

                  $("#email_field").addClass("fl-field_error");
                  $("#email_field").removeClass("af-row");
                  $("#email_label").css("color", "#C70101");
                }
                
                // messageBox
                //     .removeClass('success')
                //     .addClass('error')
                //     .html(res.message);
            }
        },

        error: function () {
            messageBox
                .show()
                .removeClass('success')
                .addClass('error')
                .html('Something went wrong. Please try again.');
        }
    });
});

// ✅ APPLY ERROR
function applyError(input) {
    const field = input.closest('.fl-field');
    if (!field) return;

    field.classList.add('fl-field_error');

    const label = field.querySelector('._label');
    if (label) label.style.color = "#C70101";
}


// ✅ RESET ERROR
function resetField(input) {
    const field = input.closest('.fl-field');
    if (!field) return;

    field.classList.remove('fl-field_error');

    const label = field.querySelector('._label');
    if (label) label.style.color = "";
}
</script>
</html>