<!DOCTYPE html>
<html>

<head>
    <title>Register Desktop Screen</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta charset="utf-8" />
    <link rel="stylesheet" href="<?php echo base_url()?>assets/css/desktop/globals.css" />
    <link rel="stylesheet" href="<?php echo base_url()?>assets/css/desktop/styleguide.css" />
    <link rel="stylesheet" href="<?php echo base_url()?>assets/css/desktop/register_style.css" />
       <!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
      width: 100px;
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
    .frame-4{
    margin-top: 72px;
    margin-left: 72px;
    width: 148px;
    height: 38px;
    }
     .frame-5 {
    display: flex;
    flex-direction: column;
    max-width: 490px;
    align-items: center;
    justify-content: center;
    gap: 8px;
    
    margin-top: 49px;
    margin-left: 72px;
}
     .paragraph {
    width:100%;
    align-self: stretch;
    margin-top: -1.00px;
    background: linear-gradient(140deg, rgba(0, 113, 206, 0.8) 4%, rgba(0, 90, 182, 1) 30%, rgba(6, 47, 135, 1) 57%);
    -webkit-background-clip: text !important;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    text-fill-color: transparent;
    font-family: var(--heading-md-bold-font-family);
    font-weight: var(--heading-md-bold-font-weight);
    color: transparent;
    font-size: var(--heading-md-bold-font-size);
    letter-spacing: var(--heading-md-bold-letter-spacing);
    line-height: var(--heading-md-bold-line-height);
    font-style: var(--heading-md-bold-font-style);
}
.paragraph-2 {
  width:100%;
  
  align-self: stretch;
  font-family: var(--body-md-font-family);
  font-weight: var(--body-md-font-weight);
  color: var(--neutralspanel-gray);
  font-size: var(--body-md-font-size);
  letter-spacing: var(--body-md-letter-spacing);
  line-height: var(--body-md-line-height);
  font-style: var(--body-md-font-style);
}
.flewit_register_block{
    margin:72px 64px 64px 48px;
}
.background_color_register{
        background-color: var(--tintsblue-2);
}
.background_color_register_right{
       background-color: var(--corepure-white);
}
.world_map{
    width:100%;
}
.fl-field_half input {
    width: 100%;
    height: 56px;
    padding: 24px 16px 8px;
    border-radius: 8px;
    border: 1px solid var(--Core-Skyline-Gradient, rgba(0, 113, 206, 0.80));
    border-radius: 10px;
    background: #fff;
    font-family: "DM Sans", Helvetica, sans-serif;
    font-size: 15px;
    font-weight: 500;
    color: #26262A;
    outline: none;
    transition: border-color .18s ease, box-shadow .18s ease;
    -webkit-appearance: none;
    appearance: none;
    box-sizing: border-box;
    margin-bottom: 16px;
}
.fl-field input {
    width: 100%;
    height: 56px;
    padding: 24px 16px 8px;
    border-radius: 8px;
    border: 1px solid var(--Core-Skyline-Gradient, rgba(0, 113, 206, 0.80));
    border-radius: 10px;
    background: #fff;
    font-family: "DM Sans", Helvetica, sans-serif;
    font-size: 15px;
    font-weight: 500;
    color: #26262A;
    outline: none;
    transition: border-color .18s ease, box-shadow .18s ease;
    -webkit-appearance: none;
    appearance: none;
    box-sizing: border-box;
    margin-bottom: 16px;
}

 .primary-button {
    width: 100%;
    display: flex;
    height: 48px;
    align-items: center;
    margin-top: 22px;
    justify-content: center;
    gap: 6px;
    padding: 13px 16px;
    position: relative;
    flex: 1;
    flex-grow: 1;
    border-radius: 8px;
    background: linear-gradient(140deg, rgba(0, 113, 206, 0.8) 4%, rgba(0, 90, 182, 1) 30%, rgba(6, 47, 135, 1) 57%);
}

 .button-text {
    position: relative;
    width: fit-content;
    font-family: var(--body-sm-bold-font-family);
    font-weight: var(--body-sm-bold-font-weight);
    color: var(--corepure-white);
    font-size: var(--body-sm-bold-font-size);
    text-align: center;
    letter-spacing: var(--body-sm-bold-letter-spacing);
    line-height: var(--body-sm-bold-line-height);
    white-space: nowrap;
    font-style: var(--body-sm-bold-font-style);
}

 .frame-20 {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    position: relative;
    align-self: stretch;
    width: 100%;
    flex: 0 0 auto;
    margin-top: 24px;
}
 .frame-19 {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    margin-top: 16px;
    gap: 24px;
    position: relative;
    align-self: stretch;
    width: 100%;
    flex: 0 0 auto;
}
 .text-wrapper-4 {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: fit-content;
    margin-top: -1.00px;
    font-family: "Inter", Helvetica;
    font-weight: 500;
    color: var(--neutralspanel-gray);
    font-size: 12px;
    text-align: center;
    letter-spacing: 0;
    line-height: normal;
}
.margin_48{
    margin-top: 48px;
    margin-bottom: 48px;
}
 .text-google-basic {
    display: flex;
    min-width: 44px;
    height: 48px;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 14px 16px;
    position: relative;
    align-self: stretch;
    width: 100%;
    background-color: #ffffff;
    border-radius: 12px;
    border: 1px solid;
    border-color: #f7f7f7;
    box-shadow: var(--effect-70);
}

 .text-wrapper-5 {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: fit-content;
    font-family: "Inter", Helvetica;
    font-weight: 500;
    color: #1f1f1f;
    font-size: 12px;
    text-align: center;
    letter-spacing: 0;
    line-height: normal;
}

a {
    text-decoration: none;
}

 .footer {
    position: relative;

    bottom: 0;
    width: 100%;
    height: 176px;
    background-color: transparent;
    background: linear-gradient(140deg, rgba(0, 113, 206, 0.8) 4%, rgba(0, 90, 182, 1) 30%, rgba(6, 47, 135, 1) 57%);
}
 .div {
    display: inline-flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 24px;
    padding: 0px 0px 6px;
    position: relative;
    flex: 0 0 auto;
}
 .frame-3 {
    display: inline-flex;
    height: 24px;
    align-items: center;
    gap: 16px;
    padding: 0px 2px 0px 0px;
    position: relative;
    flex: 0 0 auto;
}
 .frame {
    display: flex;
    width: 100%;
    align-items: flex-end;
    justify-content: space-between;
    padding: 48px 4px;
    position: absolute;
    top: calc(50.00% - 88px);
    left: calc(50.00% - 600px);
}
 .layer {
    position: relative;
    width: 127.97px;
    height: 32px;
    aspect-ratio: 4;
    margin-top: 48px;
    margin-left: 124px;
}
 .frame-2 {
    
    margin-top: 28px;
    margin-left: 124px;
}
 .text-wrapper {
    display: inline-flex;
    width: fit-content;
    margin-top: -1.00px;
    font-family: var(--body-sm-font-family);
    font-weight: var(--body-sm-font-weight);
    color: var(--tintsblue-2);
    font-size: var(--body-sm-font-size);
    letter-spacing: var(--body-sm-letter-spacing);
    line-height: var(--body-sm-line-height);
    white-space: nowrap;
    font-style: var(--body-sm-font-style);
    margin-right: 16px;
}
 .frame-3 {
    display: inline-flex;
    height: 24px;
    align-items: center;
    gap: 16px;
    padding: 0px 2px 0px 0px;
    position: relative;
    flex: 0 0 auto;
}
 .p {
    
    font-family: var(--body-sm-font-family);
    font-weight: var(--body-sm-font-weight);
    color: #ffffff;
    font-size: var(--body-sm-font-size);
    letter-spacing: var(--body-sm-letter-spacing);
    line-height: var(--body-sm-line-height);
    white-space: nowrap;
    font-style: var(--body-sm-font-style);
}
 .img {
    position: relative;
    flex: 0 0 auto;
}
 .map {
    position: absolute;
    width: 61.60%;
    height: 107.95%;
    top: -7.95%;
    left: 38.40%;
}

.media-block {
  display: flex;
  align-items: flex-start; /* Aligns both to the top edge */
  gap: 20px;
}

.media-block img {
  flex-shrink: 0;        /* Prevents the image from squeezing if text is long */
  width: 80px;           /* Sets a fixed width for the image */
  height: auto;
}

.media-block p {
  margin: 0;
}
/* Tablet Styles (Screens under 1024px) */
@media (max-width: 1024px) {
    .frame-4 {
        margin-top: 40px;
        margin-left: 40px;
        /* Width stays same or can be set to auto */
    }
}

/* Mobile Styles (Screens under 480px) */
@media (max-width: 480px) {
    .frame-4 {
        margin-top: 24px;
        margin-left: 20px;
        width: 100%; /* Often better for mobile */
        max-width: 148px; /* Prevents it from getting too big */
        height: auto; /* Allows flexibility */
    }
     .frame-5 {
    display: flex;
    flex-direction: column;
    max-width: 490px;
    align-items: center;
    justify-content: center;
    gap: 8px;    
    margin-top: 16px;
    margin-left: 24px;
}
.world_map{
    width:100%;
    height:162px;
     
}
.flewit_register_block {
    margin: 28px 24px 30px 24px;
    padding-left:10px;
}

 .layer {
    position: relative;
    width: 127.97px;
    height: 32px;
    aspect-ratio: 4;
    margin-top: 24px;
    margin-left: 24px;
}

 .frame-2 {
    
    margin-top: 24px;
    margin-left: 24px;
}
.media-block {
    border-top: 1px solid #FAFCFE;
    margin-top: 24px;
    margin-left: 24px;
    padding-top: 20px;
    width: 90%;
}
.footer{
    height:210px
}
.img {
    float:right;
}

.modal-body{
      height: 558px;
      width: 100%;
      
      margin-top: 24px;
    }

.bottom-modal {
        display: flex;
    width: 100%;
    height: 630px;
    padding: 24px 0 48px 0;
    flex-direction: column;
    gap: 24px;

    border-radius: 20px 20px 0 0;
background: var(--Tints-Blue-2, #FAFCFE);
}
}
    

    .modal-body{
      height: 558px;
      width: 576px;
      
      margin-top: 24px;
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
</head>

<body>
                
                <form id="registerForm" action="<?= base_url('auth/check_register') ?>" method="POST">
 <div class="row background_color_register" >
    <div class="col-sm-6">
        <div>
            <img class="frame-4" src="<?php echo base_url()?>assets/img/frame-37349.svg" />
             <div class="frame-5">
            <div class="paragraph">Insert tagline here</div>
            <p class="paragraph-2">
                Join thousands of aviation enthusiasts tracking flights, earning badges, and exploring the world.
            </p>
        </div>
        <div>
            <img class="world_map" src="<?php echo base_url()?>assets/icons/bg-maprouteplane.svg" />
        </div>             
        </div>
    </div>
    <div class="col-sm-6 background_color_register_right" style="padding:0px">
        <div class="flewit_register_block">
            <div class="paragraph" style="margin-bottom:6px">Create an Account</div>
            <p class="paragraph-2">Join FLEWIT — it&#39;s free, always.</p>
            <div class="row">
            <div class="col-sm-6 col-6" >
                        <div class="fl-field_half">
                            <input type="text" name="first_name" placeholder=" " required>
                            <label class="_label">First Name <span class="req">*</span></label>
                            <div class="error_message" style="display:none;">First name is required</div>
                        </div>
                        </div>
                        <div class="col-sm-6 col-6" style="padding-left:6px">
                        <div class="fl-field_half">
                            <input type="text" name="last_name" placeholder=" " required>
                            <label class="_label">Last Name <span class="req">*</span></label>
                            <div class="error_message" style="display:none;">Last name is required</div>
                        </div>
                   
        </div>  
        <div class="col-sm-12">
         
                        <div class="fl-field" id="username_field">
                            <input type="text" name="username" placeholder=" " required>
                            <label class="_label" id="username_label">Username <span class="req">*</span></label>
                            <div class="error_message" style="display:none;">Username is required</div>
                            <div id="controller_message_username" class="error_message" style="display: none";>Username</div>
                        </div>
                          
    </div>

        <div class="col-sm-12">
        <div class="fl-field" id="email_field">
                            <input type="email" name="email" placeholder=" " required>
                            <label class="_label" id="email_label">Email Address <span class="req">*</span></label>
                            <div class="error_message" style="display:none;">Valid email required</div>
                            <div id="controller_message_email" class="error_message" style="display: none">Email</div>
                        </div>
    </div>

    <div class="col-sm-12">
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
    <div class="col-sm-12" style="margin-bottom:16px">
<div class="checkbox" id="rule-length" >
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

<div class="col-sm-12">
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

<div class="col-sm-12">
     <div style="margin-top:10px;" class="confirmation">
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
                    <div class="controller_message" style="display: none;">

                  </div>
</div>
<div class="col-sm-12">
 <div class="primary-button-wrapper">
                    <button type="submit" class="primary-button" id="submit_registration">
                        <div class="button-text">Create Account</div>
                    </button>
                  </div>    
</div>
<div class="col-sm-12">
    <div class="frame-19">
                    <div class="frame-20">
                      <div class="have-account">
                        <div>Already have an account? <span class="account-login"><a href="<?php echo base_url()?>auth/login">Sign In</a></span></div>
                      </div>
                    </div>
                </div>

                 <div class="frame-20 margin_48">
                <img class="line" src="<?php echo base_url()?>assets/img/line-3.svg" />
                <div class="text-wrapper-4">or</div>
                <img class="line" src="<?php echo base_url()?>assets/img/line-3.svg" />
            </div>
</div>
<div class="col-sm-12">
 <div class="text-google-basic">
                <?php if (version_compare(PHP_VERSION, '8.1.0', '>=')): ?>
                <a href="<?= base_url('auth/google_login') ?>" class="btn-google">
                    <img class="google" src="<?php echo base_url()?>assets/img/google.svg" />
                    <div class="text-wrapper-5">Sign up with Google</div>
                </a>
                <?php else: ?>
                    <div class="btn-google" style="opacity: 0.6; cursor: not-allowed;" title="Google login requires PHP 8.1.0 or higher">
                        <img class="google" src="<?php echo base_url()?>assets/img/google.svg" />
                        <div class="text-wrapper-5">Sign up with Google </div>
                    </div>
                <?php endif; ?>
            </div>    
</div>

        </div>
        </div>
    </div>
 </div>
                                                                                  </form>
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

 <footer class="footer">
            <div class="row">
                <div class="col-sm-12">
                    <img class="layer" src="https://stg25-1107.flewit.tech/assets/img/layer-1.png">
                </div>
                <div class="col-sm-8">
                    
                    <div class="frame-2 ">
                        <div class="text-wrapper">Help/Support</div>
                        <div class="text-wrapper">FAQs</div>
                        <div class="text-wrapper">Privacy Policy</div>
                        <div class="text-wrapper">Terms &amp; Conditions</div>
                    </div>
                    </div>
                   <div class="col-sm-4 ">
                    <div class="media-block">
                    <p class="p">Follow us on social media</p>
                    <img class="img" src="https://stg25-1107.flewit.tech/assets/img/frame-1686562732.svg">
                </div>
                 </div>
                </div>
                
           
            <img class="map" src="https://stg25-1107.flewit.tech/assets/img/map.png">
        </footer>

   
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