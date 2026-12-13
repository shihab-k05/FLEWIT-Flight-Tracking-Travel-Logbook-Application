<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta charset="utf-8" />
    <link rel="stylesheet" href="<?php echo base_url()?>assets/css/desktop/globals.css" />
    <link rel="stylesheet" href="<?php echo base_url()?>assets/css/desktop/styleguide.css" />
    <link rel="stylesheet" href="<?php echo base_url()?>assets/css/desktop/login_style.css" />
    <title>Login Desktop Screen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    
.background_color_register{
        background-color: var(--tintsblue-2);
}
.background_color_register_right{
       background-color: var(--corepure-white);
       z-index: 999;
       border-radius: 12px 12px 0px 0px;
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
    margin:159px 64px 64px 48px;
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
    margin-bottom: 12px;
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

 .cancel-button {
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
   border: 1px solid var(--Core-Skyline-Gradient, rgba(0, 113, 206, 0.80));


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
 .cancel-button-text {
    position: relative;
    width: fit-content;
    font-family: var(--body-sm-bold-font-family);
    font-weight: var(--body-sm-bold-font-weight);
    font-size: var(--body-sm-bold-font-size);
    text-align: center;
    letter-spacing: var(--body-sm-bold-letter-spacing);
    line-height: var(--body-sm-bold-line-height);
    white-space: nowrap;
    font-style: var(--body-sm-bold-font-style);
    background: var(--Core-Skyline-Gradient, linear-gradient(124deg, rgba(0, 113, 206, 0.80) -8.3%, #005AB6 43.6%, #062F87 97.5%));
background-clip: text;
-webkit-background-clip: text;
-webkit-text-fill-color: transparent;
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
.fl-field_error{
  display: flex;
height: 56px;
padding: 12px 16px;
flex-direction: column;
justify-content: center;
align-items: flex-start;
gap: 10px;
align-self: stretch;
border-radius: 8px;
border: 1px solid var(--Error-Red-100, #C70101);
background: var(--Error-Red-3, #FDF7F7);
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
    padding: 24px 0px 0px 0px;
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
                .terms_condition {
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
    margin-bottom: 8px;
}

.summary{
      color: var(--Gray, #8E8E93);

/* body/sm */
font-family: var(--font-family-body, "DM Sans");
font-size: 14px;
font-style: normal;
font-weight: 400;
line-height: 125%; /* 17.5px */
letter-spacing: 0.28px;
margin-left: 32px;
margin-bottom: 24px;
    }


    .line{
      width: 140px;
      height: 1px;
      background: #EFEFF0;
      
    } 

    .model_line{
      width: 100%;
      height: 1px;
      background: #EFEFF0;
      margin-bottom: 24px;
    }
        .line2{
      width: 100%;
      height: 1px;
      background: #EFEFF0;
      margin-bottom: 5px;
      margin-top: 24px;
    }          
                 .error_message {
                    color: var(--Error-Red-100, #C70101);
  
/* body/xs-reg */
font-family: var(--font-family-body, "DM Sans");
font-size: var(--font-size-xs, 12px);
font-style: normal;
font-weight: 400;
line-height: 125%; /* 15px */
letter-spacing: 0.24px;
padding-left: 5px;
}     

.sub_title {
                   
   color: var(--Neutrals-Placeholder, #8E8E93);
/* body/xs-reg */
font-family: var(--font-family-body, "DM Sans");
font-size: var(--font-size-xs, 12px);
font-style: normal;
font-weight: 400;
line-height: 125%; /* 15px */
letter-spacing: 0.24px;
padding-left: 5px;
}
              
              .send_email_text{
              color: var(--Neutrals-Panel-Gray, #626262);

/* body/sm */
font-family: var(--font-family-body, "DM Sans");
font-size: 14px;
font-style: normal;
font-weight: 400;
line-height: 125%; /* 17.5px */
letter-spacing: 0.28px;}
   
   .send_email_flex {
  display: flex;
  flex-direction: row;
}

.send_email_flex div { 
  margin-right: 12px;
  text-align: left;  
}           
 .dasktop_map{
 display:block
 }        
 .mobile_map{
 display:none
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
    width: 100%;
        
     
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
.dasktop_map{
 display:none
 }        
 .mobile_map{
 display:block;
 }
}
</style>
</head>

<body>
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
        <div class="dasktop_map">
            <img class="world_map" src="<?php echo base_url()?>assets/icons/bg-maprouteplane.svg" />
        </div>
        <div class="mobile_map">
            <img class="world_map" src="<?php echo base_url()?>assets/img/login_mobile_map.png" />
        </div>             
        </div>
        </div>
        
        <div class="col-sm-6 background_color_register_right" style="padding:0px">
        <div class="flewit_register_block">
            <div class="paragraph" style="margin-bottom:6px">Sign In</div>
            <p class="paragraph-2" style="margin-bottom:32px">Enter your credentials to access your logbook</p>
<form id="loginForm" method="post">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="fl-field">
                                        <input type="text" class="" name="email" id="userinput" placeholder=" " required
                                            autocomplete="off">
                                        <label class="forget_label">Username or Email Address <span class="req">*</span></label>
                                        <div class="error_message" style="display:none";>Your username may be missing, invalid or incomplete.</div>
                                    </div>
                    </div>
                    
                    <div class="col-sm-12">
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
                                        <div class="error_message" style="display:none";>Your Password may be missing, invalid or incomplete.</div>
                                    </div>
                    </div>
                    <div class="col-sm-12">
                         <div class="frame-8">
                        <div class="primary-button-wrapper">
                            <div class="primary-button" id="submit_buttom">
                                <div class="button-text">Sign In</div>
                            </div>
                        </div>
                        <div class="">
                          <div class="forgot-button-text" id="openPrivacy">
                            <div class="forgot-button-text"><span class="link" >Forgot Password?</span></div>
                          </div>
                        </div>
                        <div class="">
                          <div class="no-account">
                            <div>Don't have an account? <span class="account-create"><a href="<?php echo base_url()?>auth/register">Create an Account</a></span></div>
                          </div>
                        </div>
                    </div>
                    </div>

                </div>
          </form>
          <div class="row">
            <div class="col-sm-12">
                <div class="frame-20 margin_48">
                <img class="line" src="<?php echo base_url()?>assets/img/line-3.svg" />
                <div class="text-wrapper-4">or</div>
                <img class="line" src="<?php echo base_url()?>assets/img/line-3.svg" />
            </div>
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
    
<div class="bottom-modal-overlay" id="privacyModal">
    <div class="bottom-modal">
        <div>
          <div class="terms_condition" style="padding:0 32px 0 32px;">
            <div>Find Your Account</div>
            
            <div>
               <img src="<?php echo base_url()?>assets/img/model_close.svg" onclick="closeprivacyModal()">
            </div>
          </div>
          <div class="summary">
         Enter your username or email.
        </div>
          <div class="model_line">

          </div>
      <div class="modal-body" style="padding:0 32px 32px 32px;">
        <!-- ejaz-->
        <div class="terms-data">
        <form id="forget_password_form" method="post">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="fl-field">
                                        <input type="text" class="" name="email" id="forget_username" placeholder=" " required
                                            autocomplete="off">
                                        <label class="_label">Username or Email Address <span class="req">*</span></label>
                                        
                                    </div>
                                    <div class="sub_title" >You may receive an email or SMS notifications from us for security and login purposes.</div>
                                    <div class="line2"></div>
                    </div>
                    <div class="col-sm-6 col-6">
                        <div class="primary-button-wrapper">
                            <div class="cancel-button" id="forget_cancel" onclick="closeprivacyModal()">
                                <div class="cancel-button-text">Cancel</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-6">
                        <div class="primary-button-wrapper">
                            <div class="primary-button" id="forget_next">
                                <div class="button-text">Next</div>
                            </div>
                        </div>
                    </div>
                    </div>
                    </form>


          </div>

      </div>

      </div>
    </div>
</div>
<div class="bottom-modal-overlay" id="send_email">
    <div class="bottom-modal">
        <div>
          <div class="terms_condition" style="padding:0 32px 0 32px;">
            <div>Email Sent</div>
            
            <div>
               <img src="<?php echo base_url()?>assets/img/model_close.svg" onclick="closeBottomModal()">
            </div>
          </div>
          <div class="model_line">         </div>
      <div class="modal-body" style="padding:0 32px 32px 32px;">
        
        <div class="terms-data">
                <div class="row">
                    <div class="col-sm-12 send_email_flex">
                        <div><img src="<?php echo base_url()?>assets/img/circle_check_tick.svg"></div>
                        <div><span class="send_email_text" id="email_msg">We sent an email to  No mail find with a link to get back into your account.</span></div>
                    </div>

                      <div class="col-sm-6 col-6">
                        <div class="primary-button-wrapper">
                            <div class="cancel-button" id="forget_resend">
                                <div class="cancel-button-text">Resend Email</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-6">
                        <div class="primary-button-wrapper">
                            <div class="primary-button" id="forget_ok" onclick="closeBottomModal()">
                                <div class="button-text">Okay</div>
                            </div>
                        </div>
                    </div>
                </div>
                    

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
        
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.1/dist/sweetalert2.all.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('#openPrivacy').on('click', function () {
    $('#privacyModal').addClass('active');
});

// $('#forget_next').on('click', function () {
//       $('#privacyModal').removeClass('active');
//     $('#send_email').addClass('active');
// });

// Close modal
function closeBottomModal() {
    $('#send_email').removeClass('active');
}

function closeprivacyModal() {
    $('#privacyModal').removeClass('active');
}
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
                  $("#userinput").css({
    'display': 'flex',
    'height': '56px',
    'padding': '12px 16px',
    'flex-direction': 'column',
    'justify-content': 'center',
    'align-items': 'flex-start',
    'gap': '10px',
    'align-self': 'stretch',
    'border-radius': '8px',
    'border': '1px solid #C70101', // Fallback for the CSS variable
    'background': '#FDF7F7'        // Fallback for the CSS variable
});
                $("#flightNoInput").css({
    'display': 'flex',
    'height': '56px',
    'padding': '12px 16px',
    'flex-direction': 'column',
    'justify-content': 'center',
    'align-items': 'flex-start',
    'gap': '10px',
    'align-self': 'stretch',
    'border-radius': '8px',
    'border': '1px solid #C70101', // Fallback for the CSS variable
    'background': '#FDF7F7'        // Fallback for the CSS variable
});
                 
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


    // Login form submit
    $('#forget_next').on("click", function (e) {
        e.preventDefault();
        var username = $("#forget_username").val();

        $.ajax({
            url: '<?= site_url("Auth/forget_password_check_email") ?>',
            type: 'POST',
            data: { "email": username},
            dataType: 'json',
            success: function (res) {
            
                if (res.response == true) {
                    $('#privacyModal').removeClass('active');
                    $('#send_email').addClass('active');
                    $("#email_msg").html(res.msg);
                } else {
                        $("#forget_username").css({
    'display': 'flex',
    'height': '56px',
    'padding': '12px 16px',
    'flex-direction': 'column',
    'justify-content': 'center',
    'align-items': 'flex-start',
    'gap': '10px',
    'align-self': 'stretch',
    'border-radius': '8px',
    'border': '1px solid #C70101', // Fallback for the CSS variable
    'background': '#FDF7F7'        // Fallback for the CSS variable
});
                }
            },
            error: function () {
                Swal.fire({ icon: 'error', title: 'Something went wrong', text: 'Please try again.', confirmButtonColor: '#ef4444' });
                btn.prop('disabled', false).text('Sign In');
            }
        });
    });

    // Login form submit
    $('#forget_resend').on("click", function (e) {
        e.preventDefault();
        var username = $("#forget_username").val();

        $.ajax({
            url: '<?= site_url("Auth/resend_forget_password_check_email") ?>',
            type: 'POST',
            data: { "email": username},
            dataType: 'json',
            success: function (res) {
            
                if (res.response == true) {
                    $('#privacyModal').removeClass('active');
                    $('#send_email').addClass('active');
                    $("#email_msg").html(res.msg);
                } else {
                        $("#forget_username").css({
    'display': 'flex',
    'height': '56px',
    'padding': '12px 16px',
    'flex-direction': 'column',
    'justify-content': 'center',
    'align-items': 'flex-start',
    'gap': '10px',
    'align-self': 'stretch',
    'border-radius': '8px',
    'border': '1px solid #C70101', // Fallback for the CSS variable
    'background': '#FDF7F7'        // Fallback for the CSS variable
});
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