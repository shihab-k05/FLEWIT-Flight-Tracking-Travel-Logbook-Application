<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — FLEWIT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.1/dist/sweetalert2.min.css">
    
    <style>
        :root {
  --coresky-blue: rgba(0, 113, 206, 1);
  --corecruise-blue: rgba(0, 90, 182, 1);
  --corealtitude-blue: rgba(6, 47, 135, 1);
  --corejet-black: rgba(38, 38, 42, 1);
  --corewaypoint-coral: rgba(245, 79, 94, 1);
  --corerunway-yellow: rgba(255, 183, 27, 1);
  --corepure-white: rgba(255, 255, 255, 1);
  --tintsblue-80: rgba(51, 141, 216, 1);
  --tintsblue-60: rgba(102, 170, 226, 1);
  --tintsblue-40: rgba(153, 198, 235, 1);
  --tintsblue-20: rgba(204, 227, 245, 1);
  --tintsblue-10: rgba(229, 241, 250, 1);
  --tintsblue-2: rgba(250, 252, 254, 1);
  --tintscoral-80: rgba(247, 114, 126, 1);
  --tintscoral-60: rgba(249, 149, 158, 1);
  --tintscoral-40: rgba(251, 185, 191, 1);
  --tintscoral-20: rgba(253, 220, 223, 1);
  --tintscoral-10: rgba(254, 237, 239, 1);
  --tintsyellow-80: rgba(255, 197, 73, 1);
  --tintsyellow-60: rgba(255, 212, 118, 1);
  --tintsyellow-40: rgba(255, 226, 164, 1);
  --tintsyellow-20: rgba(255, 241, 209, 1);
  --tintsyellow-10: rgba(255, 248, 232, 1);
  --neutralscloud-blue: rgba(241, 247, 254, 1);
  --neutralsmist-white: rgba(250, 250, 250, 1);
  --neutralssoft-gray: rgba(247, 247, 247, 1);
  --neutralslight-gray: rgba(241, 241, 241, 1);
  --neutralsrunway-gray: rgba(196, 196, 196, 1);
  --neutralsplaceholder: rgba(142, 142, 147, 1);
  --neutralspanel-gray: rgba(98, 98, 98, 1);
  --neutralsmidnight-black: rgba(3, 25, 6, 1);
  --neutralsoverlay: rgba(38, 38, 42, 0.4);
  --successgreen-100: rgba(27, 94, 32, 1);
  --successgreen-80: rgba(56, 142, 60, 1);
  --successgreen-60: rgba(76, 175, 80, 1);
  --successgreen-40: rgba(129, 199, 132, 1);
  --successgreen-20: rgba(201, 241, 202, 1);
  --successgreen-10: rgba(239, 255, 240, 1);
  --successgreen-5: rgba(237, 247, 237, 1);
  --errorred-100: rgba(199, 1, 1, 1);
  --errorred-80: rgba(241, 0, 0, 1);
  --errorred-60: rgba(255, 44, 44, 1);
  --errorred-40: rgba(255, 107, 107, 1);
  --errorred-20: rgba(255, 209, 221, 1);
  --errorred-10: rgba(255, 239, 239, 1);
  --errorred-3: rgba(253, 247, 247, 1);
  --label-sm-semibold-font-family: "DM Sans", Helvetica;
  --label-sm-semibold-font-weight: 600;
  --label-sm-semibold-font-size: 8px;
  --label-sm-semibold-letter-spacing: 0.02px;
  --label-sm-semibold-line-height: 120.00000476837158%;
  --label-sm-semibold-font-style: normal;
  --label-sm-reg-font-family: "DM Sans", Helvetica;
  --label-sm-reg-font-weight: 400;
  --label-sm-reg-font-size: 8px;
  --label-sm-reg-letter-spacing: 0.02px;
  --label-sm-reg-line-height: 120.00000476837158%;
  --label-sm-reg-font-style: normal;
  --caption-sm-font-family: "DM Sans", Helvetica;
  --caption-sm-font-weight: 300;
  --caption-sm-font-size: 10px;
  --caption-sm-letter-spacing: 0.025px;
  --caption-sm-line-height: 120.00000476837158%;
  --caption-sm-font-style: normal;
  --caption-sm-reg-font-family: "DM Sans", Helvetica;
  --caption-sm-reg-font-weight: 400;
  --caption-sm-reg-font-size: 10px;
  --caption-sm-reg-letter-spacing: 0.025px;
  --caption-sm-reg-line-height: 120.00000476837158%;
  --caption-sm-reg-font-style: normal;
  --caption-sm-semibold-font-family: "DM Sans", Helvetica;
  --caption-sm-semibold-font-weight: 600;
  --caption-sm-semibold-font-size: 10px;
  --caption-sm-semibold-letter-spacing: 0.025px;
  --caption-sm-semibold-line-height: 120.00000476837158%;
  --caption-sm-semibold-font-style: normal;
  --body-lg-font-family: "DM Sans", Helvetica;
  --body-lg-font-weight: 400;
  --body-lg-font-size: 20px;
  --body-lg-letter-spacing: 0.4px;
  --body-lg-line-height: 120.00000476837158%;
  --body-lg-font-style: normal;
  --body-lg-bold-font-family: "DM Sans", Helvetica;
  --body-lg-bold-font-weight: 600;
  --body-lg-bold-font-size: 20px;
  --body-lg-bold-letter-spacing: 0.4px;
  --body-lg-bold-line-height: 120.00000476837158%;
  --body-lg-bold-font-style: normal;
  --body-md-font-family: "DM Sans", Helvetica;
  --body-md-font-weight: 400;
  --body-md-font-size: 16px;
  --body-md-letter-spacing: 0.32px;
  --body-md-line-height: 120.00000476837158%;
  --body-md-font-style: normal;
  --body-md-bold-font-family: "DM Sans", Helvetica;
  --body-md-bold-font-weight: 600;
  --body-md-bold-font-size: 16px;
  --body-md-bold-letter-spacing: 0.32px;
  --body-md-bold-line-height: 120.00000476837158%;
  --body-md-bold-font-style: normal;
  --body-sm-font-family: "DM Sans", Helvetica;
  --body-sm-font-weight: 400;
  --body-sm-font-size: 14px;
  --body-sm-letter-spacing: 0.28px;
  --body-sm-line-height: 125%;
  --body-sm-font-style: normal;
  --body-sm-bold-font-family: "DM Sans", Helvetica;
  --body-sm-bold-font-weight: 600;
  --body-sm-bold-font-size: 14px;
  --body-sm-bold-letter-spacing: 0.28px;
  --body-sm-bold-line-height: 120.00000476837158%;
  --body-sm-bold-font-style: normal;
  --body-xs-light-font-family: "DM Sans", Helvetica;
  --body-xs-light-font-weight: 300;
  --body-xs-light-font-size: 12px;
  --body-xs-light-letter-spacing: 0.24px;
  --body-xs-light-line-height: 125%;
  --body-xs-light-font-style: normal;
  --body-xs-reg-font-family: "DM Sans", Helvetica;
  --body-xs-reg-font-weight: 400;
  --body-xs-reg-font-size: 12px;
  --body-xs-reg-letter-spacing: 0.24px;
  --body-xs-reg-line-height: 125%;
  --body-xs-reg-font-style: normal;
  --body-xs-bold-font-family: "DM Sans", Helvetica;
  --body-xs-bold-font-weight: 600;
  --body-xs-bold-font-size: 12px;
  --body-xs-bold-letter-spacing: 0.24px;
  --body-xs-bold-line-height: 120.00000476837158%;
  --body-xs-bold-font-style: normal;
  --heading-xl-font-family: "DM Sans", Helvetica;
  --heading-xl-font-weight: 600;
  --heading-xl-font-size: 40px;
  --heading-xl-letter-spacing: 0.8px;
  --heading-xl-line-height: 120.00000476837158%;
  --heading-xl-font-style: normal;
  --heading-lg-font-family: "DM Sans", Helvetica;
  --heading-lg-font-weight: 600;
  --heading-lg-font-size: 32px;
  --heading-lg-letter-spacing: 0.64px;
  --heading-lg-line-height: 120.00000476837158%;
  --heading-lg-font-style: normal;
  --heading-md-font-family: "DM Sans", Helvetica;
  --heading-md-font-weight: 400;
  --heading-md-font-size: 24px;
  --heading-md-letter-spacing: 0.48px;
  --heading-md-line-height: 120.00000476837158%;
  --heading-md-font-style: normal;
  --heading-md-bold-font-family: "DM Sans", Helvetica;
  --heading-md-bold-font-weight: 600;
  --heading-md-bold-font-size: 24px;
  --heading-md-bold-letter-spacing: 0.48px;
  --heading-md-bold-line-height: 100%;
  --heading-md-bold-font-style: normal;
  --display-lg-font-family: "DM Sans", Helvetica;
  --display-lg-font-weight: 600;
  --display-lg-font-size: 64px;
  --display-lg-letter-spacing: 1.28px;
  --display-lg-line-height: 120.00000476837158%;
  --display-lg-font-style: normal;
  --display-md-font-family: "DM Sans", Helvetica;
  --display-md-font-weight: 600;
  --display-md-font-size: 48px;
  --display-md-letter-spacing: 0.96px;
  --display-md-line-height: 120.00000476837158%;
  --display-md-font-style: normal;
  --button-m-font-family: "Roboto", Helvetica;
  --button-m-font-weight: 500;
  --button-m-font-size: 16px;
  --button-m-letter-spacing: 0.5px;
  --button-m-line-height: 100%;
  --button-m-font-style: normal;
  --effect-70: 10px 12px 40px 4px rgba(0, 90, 182, 0.06);
  --effect-80: 0px 2px 12px 0px rgba(0, 90, 182, 0.08);
  --effect-100: 0px 1px 12px 0px rgba(0, 0, 0, 0.25);
}

       @import url("https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css");
@import url("https://fonts.googleapis.com/css?family=DM+Sans:var(--heading-lg-font-weight),var(--body-md-bold-font-weight),var(--body-md-font-weight),var(--body-sm-font-weight),var(--body-xs-bold-font-weight),var(--body-sm-bold-font-weight)|Inter:600|Roboto:var(--button-m-font-weight)");
* {
  -webkit-font-smoothing: antialiased;
  box-sizing: border-box;
}
html,
body {
  margin: 0px;
  height: 100%;
}
/* a blue color as a generic focus style */
button:focus-visible {
  outline: 2px solid #4a90e2 !important;
  outline: -webkit-focus-ring-color auto 5px !important;
}
a {
  text-decoration: none;
}


        body {
            font-family: "DM Sans", Helvetica;
            min-height: 100vh;
            background: #f0f4f8;
        }

        a { text-decoration: none; color: inherit; }

        /* ── LEFT PANEL ─────────────────────────────────────────── */
        .auth-left {
            flex: 1;
            position: relative;
            display: flex;
            flex-direction: column;
            padding: 71px 72px;
            background: #f0f4f8;
        }

        /* Map background image */
        .hex-map {
            position: absolute;
            inset: 0;
            top: 250px;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            background-image: url('<?= base_url('assets/icons/bg-maprouteplane.svg') ?>');
            background-size: 780px;
            background-position: bottom;
            background-repeat: no-repeat;
        }

        .auth-left-content {
            position: relative;
            z-index: 2;
        }

        /* Logo */
        .auth-logo {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 49.47px;
        }
        .auth-logo img {
            height: 37.891px;;
            width: 148px;
            aspect-ratio: 148.00/37.89;
        }

        .auth-headline {
            /* font-size: x-large;
            font-weight: 600;
            background: linear-gradient(140deg, rgba(1, 103, 186, 0.8) 4%, rgba(0, 90, 182, 1) 30%, rgb(10, 66, 187) 57%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;

            line-height: 1.2;
            margin-bottom: 14px; */
            align-self: stretch;
            font-family:  "DM Sans";
            font-size: var(--font-size-xl, 24px);
            font-style: normal;
            font-weight: 600;
            line-height: 100%; /* 24px */
            letter-spacing: 0.48px;
            background: linear-gradient(124deg, rgba(0, 113, 206, 0.80) -8.3%, #005AB6 43.6%, #062F87 97.5%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 8px;
        }

        .auth-subline {
            /* font-size: 14px;
            color: #626262;
            line-height: 1.7;
            max-width: 390px; */

            color: var(--Neutrals-Panel-Gray, #626262);
/* body/md */
font-family: var(--font-family-body, "DM Sans");
font-size: var(--font-size-sm, 16px);
font-style: normal;
font-weight: 400;
line-height: 120%; /* 19.2px */
letter-spacing: 0.32px;
width:490px
        }

        /* Flight path illustration */
        .flight-path-wrap {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            top: 70px;
            z-index: 1;
            pointer-events: none;
            display: flex;
            align-items: center;
            justify-content: center;
            
        }
        .flight-path-wrap img {
            width: 55%;
            object-fit: cover;
            mar
        }


        .flight-path-wrap .flight-icon {
            position: absolute;
            width: 48px;
            top: 43.5%;
        }

        /* ── RIGHT PANEL ────────────────────────────────────────── */
        .auth-right {
            width: 50%;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            padding: 60px 64px;
            overflow-y: auto;
        }

        .auth-card {
            width: 100%;
            max-width: 550px;
        }

        .auth-card-title {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(140deg, rgba(1, 103, 186, 0.8) 4%, rgba(0, 90, 182, 1) 30%, rgb(10, 66, 187) 57%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 6px;
        }

        .auth-card-sub {
            font-size: 14px;
            color: #626262;
            margin-bottom: 32px;
        }

        /* Error */
        .auth-error {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fff5f5;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13.5px;
            font-weight: 600;
        }

        /* Form groups */
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0;
            margin-bottom: 24px;
            position: relative;
        }

        .form-group label {
            position: absolute;
            left: 16px;
            top: 18px;
            font-size: 14px;
            font-weight: 500;
            color: #b8c0d4;
            pointer-events: none;
            transition: all 0.3s ease;
            transform-origin: left center;
            background: white;
            padding: 0 4px;
            line-height: 1;
        }

        .form-group label span.required {
            color: #1a3faa;
            margin-left: 2px;
        }

        .form-group input {
            width: 100%;
            padding: 18px 16px 14px 16px;
            border-radius: 10px;
            border: 1.5px solid #d8dff0;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            color: #1a2340;
            background: #ffffff;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }

        .form-group input:focus {
            border-color: #3859bf;
            box-shadow: 0 0 0 3px rgba(26,63,170,.08);
        }

        .form-group input:focus + label,
        .form-group input:not(:placeholder-shown) + label {
            top: -8px;
            font-size: 12px;
            color: #3655b0;
            font-weight: 600;
        }

        .form-group input::placeholder {
            color: transparent;
        }

        /* Password toggle */
        .pw-wrap {
            position: relative;
            width: 100%;
        }

        .pw-wrap input {
            padding-right: 44px;
            width: 100%;
        }

        .pw-wrap label {
            position: absolute;
            left: 16px;
            top: 18px;
            font-size: 14px;
            font-weight: 500;
            color: #b8c0d4;
            pointer-events: none;
            transition: all 0.3s ease;
            transform-origin: left center;
            background: white;
            padding: 0 4px;
            line-height: 1;
            z-index: 2;
        }

        .pw-wrap input:focus + label,
        .pw-wrap input:not(:placeholder-shown) + label {
            top: -8px;
            font-size: 12px;
            color: #1a3faa;
            font-weight: 600;
        }

        .pw-wrap input:focus {
            border-color: #0040ff;
            box-shadow: 0 0 0 3px rgba(26,63,170,.08);
        }

        .pw-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #8a93a8;
            font-size: 16px;
            padding: 0;
            line-height: 1;
            display: flex;
            align-items: center;
            z-index: 3;
        }

        .pw-toggle:hover { color: #1a3faa; }

        /* Sign In button */
        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(140deg, rgba(1, 103, 186, 0.8) 4%, rgba(0, 90, 182, 1) 30%, rgb(10, 66, 187) 57%);;
            color: white;
            border: none;
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: .3px;
            transition: background .2s, box-shadow .2s, transform .15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 4px;
        }

        .btn-submit:hover {
            background: #1535a0;
            box-shadow: 0 6px 20px rgba(26,63,170,.28);
            transform: translateY(-1px);
        }

        .btn-submit:disabled {
            opacity: .65;
            cursor: not-allowed;
            transform: none;
        }

        /* Don't have an account */
        .auth-links {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
            color: #626262;
        }

        .auth-links a {
            background: linear-gradient(140deg, rgba(1, 103, 186, 0.8) 4%, rgba(0, 90, 182, 1) 30%, rgb(10, 66, 187) 57%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 600;
        }

        .auth-links a:hover { color: #0f2880; }

        /* Divider */
        .auth-divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 40px 0;
            color: #626262;
            font-size: 13px;
            font-weight: 500;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e4e8f4;
        }

        /* Google button */
        .btn-google {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 20px;
            background: white;
            color: #3a4460;
            border: 1.5px solid #d8dff0;
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: border-color .2s, box-shadow .2s, transform .15s;
            text-decoration: none;
        }

        .btn-google:hover {
            border-color: #4285F4;
            box-shadow: 0 4px 14px rgba(66,133,244,.15);
            transform: translateY(-1px);
            color: #1a2340;
        }

        .btn-google img {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        /* Responsive */
        @media (max-width: 900px) {
            body { overflow: auto; }
            .auth-left { display: none; }
            .auth-right { width: 100%; padding: 40px 28px; min-height: 100vh; }
        }

        /* ============================================================
   FOOTER
   ============================================================ */
.footer {
    position: relative;
    margin-top: 80px;
    background: linear-gradient(140deg, rgba(0, 113, 206, 0.8) 4%, rgba(0, 90, 182, 1) 30%, rgba(6, 47, 135, 1) 57%);
    overflow: hidden;
    /* width: 1440px; */
    height: 176px;
    margin: auto;
}

/* Hexagon / world-map texture overlay */
.footer::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(circle, rgba(255,255,255,.07) 1px, transparent 1px);
    background-size: 20px 20px;
    pointer-events: none;
    z-index: 0;
}

/* Subtle world-map silhouette using a dot grid mask */
.footer::after {
    content: '';
    position: absolute;
    right: 0;
    top: 0;
    width: 60%;
    height: 100%;
    background: radial-gradient(ellipse 80% 80% at 80% 50%,
        rgba(0,40,130,.35) 0%, transparent 70%);
    pointer-events: none;
    z-index: 0;
}

.footer-inner {
    position: relative;
    z-index: 1;
    max-width: 1440px;
    margin: auto;
    padding: 40px 125px ;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 24px;
}
.footer-inner::after {
    content: "";
    position: absolute;
    top: 0;
    right: 100px;

    width: 50%;     /* right half */
    height: 110%;   /* FULL height (important) */

    background-image: url("<?= base_url('assets/css/map-2.png') ?>");
    background-size: cover;
    background-repeat: no-repeat;
    background-position: right center; /* anchor to right */

    z-index: -1;
}

/* Logo block */
.footer-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 24px;
    text-decoration: none;
    width: 127.97px;
    height: 32px;
}

.footer-logo-icon {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    background: rgba(255,255,255,.2);
    border: 1.5px solid rgba(255,255,255,.3);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 16px;
    flex-shrink: 0;
}

.footer-logo-text {
    font-size: 18px;
    font-weight: 700;
    color: white;
    letter-spacing: -.2px;
}

/* Left block — logo + links */
.footer-left {
    display: flex;
    flex-direction: column;
}

.footer-links {
    display: flex;
    align-items: center;
    gap: 28px;
    flex-wrap: wrap;
}

.footer-link {
    font-size: 14px;
    font-weight: 400;
    color: rgba(250, 252, 254, 1);
    text-decoration: none;
    transition: var(--t-fast);
}

.footer-link:hover { color: white; }

/* Right block — social */
.footer-right {
    display: flex;
    align-items: center;
    margin-top: 42px;

}

.footer-social-label {
    font-size: 14px;
    color: #ffffff;
    font-weight: 400;
    white-space: nowrap;
    margin-right: 10px;
}

.footer-social-btn {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    text-decoration: none;
    transition: var(--t-fast);
}

.footer-social-btn:hover {
    background: rgba(255,255,255,.28);
    border-color: rgba(255,255,255,.5);
    transform: translateY(-2px);
}
    </style>
</head>
<body>

<!-- ── LEFT PANEL ────────────────────────────────────────────── -->
 <div style="display: flex; width: 100%; min-height: 100vh;">


<div class="auth-left">
  <div class="auth-left-content">
        <!-- Logo -->
        <div class="auth-logo">
            <img src="<?= base_url('assets/icons/logo-flewit.svg') ?>" alt="FLEWLT Logo">
        </div>
        <div class="auth-headline">Welcome back, Aviator.</div>
        <div class="auth-subline">Your personal flight logbook is waiting. Track routes, earn badges, and explore your aviation story.</div>
    </div>
    <!-- Map background image -->
     <img class="flight-icon" src="<?= base_url('assets/icons/bg-maprouteplane.svg') ?>" alt="Flight">

    <!-- Flight path SVG -->
    

  
</div>

<!-- ── RIGHT PANEL ───────────────────────────────────────────── -->
<div class="auth-right">
    <div class="auth-card">

        <div class="auth-card-title">Sign In</div>
        <div class="auth-card-sub">Enter your credentials to access your logbook</div>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="auth-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <?= $this->session->flashdata('error') ?>
            </div>
        <?php endif; ?>

        <form id="loginForm">
            <div class="form-group">
                <input
                    type="text"
                    name="email"
                    required
                    placeholder=" "
                    autocomplete="username"
                >
                <label>Username or Email Address <span class="required">*</span></label>
            </div>

            <div class="form-group">
                <div class="pw-wrap">
                    <input
                        type="password"
                        name="password"
                        id="passwordInput"
                        required
                        placeholder=" "
                        autocomplete="current-password"
                    >
                    <label>Password <span class="required">*</span></label>
                    <button type="button" class="pw-toggle" id="pwToggle" aria-label="Toggle password visibility">
                        <i class="bi bi-eye-slash" id="pwIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-submit" id="loginBtn">
                Sign In
            </button>
        </form>

        <div class="auth-links">
            Don't have an account? <a href="<?= site_url('Auth/register') ?>">Create an Account</a>
        </div>

        <div class="auth-divider">or</div>

        <?php if (version_compare(PHP_VERSION, '8.1.0', '>=')): ?>
            <a href="<?= base_url('auth/google_login') ?>" class="btn-google">
                <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google">
                Sign up with Google
            </a>
        <?php else: ?>
            <div class="btn-google" style="opacity: 0.6; cursor: not-allowed;" title="Google login requires PHP 8.1.0 or higher">
                <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google">
                Sign up with Google (Unavailable)
            </div>
        <?php endif; ?>

    </div>
</div>
 </div>
<!-- ═══ FOOTER ══════════════════════════════════════════════ -->
    <footer class="footer" >
        <div class="footer-inner">

            <!-- Left: Logo + Links -->
            <div class="footer-left">
                <a href="<?= base_url() ?>" class="footer-logo">
                    <!-- <div class="footer-logo-icon">
                        <i class="bi bi-airplane-engines"></i>
                    </div>
                    <span class="footer-logo-text">FLEWLT</span> -->

                    <img style="width: 127.97px; height: 32px;" src="<?= base_url()?>assets/icons/flewlt-footer-logo.png" alt="">
                </a>
                <div class="footer-links">
                    <a href="#" class="footer-link">Help/Support</a>
                    <a href="#" class="footer-link">FAQs</a>
                    <a href="#" class="footer-link">Privacy Policy</a>
                    <a href="#" class="footer-link">Terms &amp; Conditions</a>
                </div>
            </div>

            <!-- Right: Social -->
            <div class="footer-right">
                <span class="footer-social-label">Follow us on social media</span>
                <a href="#" class="footer-social-btn" title="Facebook">
                    <i class="bi bi-facebook"></i>
                </a>
                <a href="#" class="footer-social-btn" title="Instagram">
                    <i class="bi bi-instagram"></i>
                </a>
            </div>

        </div>
    </footer>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.1/dist/sweetalert2.all.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Password toggle
    document.getElementById('pwToggle').addEventListener('click', function () {
        const input = document.getElementById('passwordInput');
        const icon = document.getElementById('pwIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye-slash';
        }
    });

    // Login form submit
    $('#loginForm').submit(function (e) {
        e.preventDefault();
        const btn = $('#loginBtn');
        btn.prop('disabled', true).text('Signing in...');

        $.ajax({
            url: '<?= site_url("Auth/login") ?>',
            type: 'POST',
            data: $(this).serialize() + '&ajax=1',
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
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Failed',
                        text: res.message || 'Invalid credentials.',
                        confirmButtonColor: '#ef4444',
                        confirmButtonText: 'Try Again'
                    });
                    btn.prop('disabled', false).text('Sign In');
                }
            },
            error: function () {
                Swal.fire({ icon: 'error', title: 'Something went wrong', text: 'Please try again.', confirmButtonColor: '#ef4444' });
                btn.prop('disabled', false).text('Sign In');
            }
        });
    });
</script>
</body>
</html>