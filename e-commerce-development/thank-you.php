<?php
session_start();
require 'config.php';
require 'db.php';   // <-- add this, pehle missing tha

if (!isset($_SESSION['form_submitted']) || $_SESSION['form_submitted'] !== true) {
    header("Location: " . $base_url . "/e-commerce-development/");
    exit;
}
$formData = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : [];

// Confirm ki user thank-you page tak pahuncha
if (!empty($formData['enquiry_id'])) {
    $eid = (int) $formData['enquiry_id'];
    mysqli_query($conn, "UPDATE wm_service_web_enquiries SET thankyou_shown=1 WHERE id=$eid");
}

unset($_SESSION['form_submitted']);
unset($_SESSION['form_data']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Thank You | Web Mingo</title>


<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-2ZLFLJ108R"></script>

<script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }

    gtag('js', new Date());

    // GA4
    gtag('config', 'G-2ZLFLJ108R');

    // Google Ads - E-Commerce Lead Form Submission
    gtag('event', 'conversion', {
        'send_to': 'AW-18376153007/FzwuCPCrveIcEK-vt7pE'
    });
</script>
<!-- Google Tag Manager -->
<script>
(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-MZWFDTQ4');
</script>
<!-- End Google Tag Manager -->

<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '369145566574383');
fbq('track', 'PageView');
</script>

<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=369145566574383&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->

<link rel="icon" href="favicon.ico" type="image/x-icon">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>

<style>
    body {
        margin: 0;
        background: linear-gradient(135deg, #e0f7fa, #ffffff);
        font-family: 'Inter', system-ui, sans-serif;
    }

    .ty-wrap {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        min-height: 100vh;
        padding: 40px 20px;
        box-sizing: border-box;
    }

    .ty-card {
        text-align: center;
        padding: 36px 28px;
        background-color: #ffffff;
        border-radius: 18px;
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
        max-width: 460px;
        width: 100%;
    }

    .ty-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 16px;
        border-radius: 50%;
        background: rgba(0, 191, 165, 0.12);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #00bfa5;
        font-size: 26px;
    }

    .ty-card h1 {
        font-size: 26px;
        color: #0A2540;
        font-weight: 800;
        margin: 0 0 10px;
        line-height: 1.2;
    }

    .ty-card .ty-subtext {
        font-size: 15px;
        color: #55606b;
        line-height: 1.55;
        margin: 0 0 22px;
    }

    .ty-details {
        text-align: left;
        background: #f7fafb;
        border: 1px solid #eef1f2;
        border-radius: 12px;
        padding: 16px 18px;
        margin-bottom: 22px;
    }

    .ty-details h2 {
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #000;
            margin: 0 0 10px;
    }

    .ty-details ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .ty-details li {
        display: flex;
        flex-direction: column;
        gap: 2px;
        padding: 10px 0;
        border-bottom: 1px solid #eef1f2;
        font-size: 14px;
        color: #1f2937;
    }

    .ty-details li:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .ty-details li:first-child {
        padding-top: 0;
    }

    .ty-details li strong {
        color: #8a9099;
        font-weight: 600;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: .03em;
    }

    .ty-details li span {
        font-weight: 600;
        color: #0A2540;
        word-break: break-word;
    }

    .ty-actions {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .ty-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 14px 20px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
        border: 2px solid transparent;
        cursor: pointer;
        box-sizing: border-box;
    }

    .ty-btn-outline {
        background: #ffffff;
        color: #0A2540;
        border-color: #d7dde2;
    }

    .ty-btn-outline:hover {
        background: #f5f7f8;
        border-color: #0A2540;
    }

    .ty-btn-whatsapp {
        background: #25D366;
        color: #ffffff;
    }

    .ty-btn-whatsapp:hover {
        background: #1ebe5a;
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(37, 211, 102, 0.3);
    }

    @media (min-width: 480px) {
        .ty-actions {
            flex-direction: row;
            flex-wrap: wrap;
        }

        .ty-btn {
            width: auto;
            flex: 1 1 auto;
        }
    }

    @media (max-width: 480px) {
        .ty-wrap {
            padding: 24px 16px;
        }

        .ty-card {
            padding: 28px 20px;
            border-radius: 14px;
        }

        .ty-card h1 {
            font-size: 23px;
        }

        .ty-icon {
            width: 52px;
            height: 52px;
            font-size: 22px;
            margin-bottom: 14px;
        }
    }

    .footer {
        text-align: center;
        padding: 20px;
        background: #0A2540;
        color: #fff;
        margin-top: 40px;
    }

    .footer a {
        color: #D4AF37;
        text-decoration: none;
    }

     .footer-strip {
            display: none !important;
        }
 body .footer-strip {
                    position: fixed;
                    bottom: 0;
                    left: 0;
                    right: 0;
                    z-index: 40;
                    background: var(--gradient-a);
                    display: none !important;
                }

                @media (max-width: 991px) {
                    body .footer-strip {
                        display: block !important;
                    }
                }

                body .footer-strip ul {
                    display: flex;
                    margin: 0;
                    padding: 0;
                    list-style: none;
                }

                body .footer-strip ul li {
                    flex: 1;
                }

                /* First item */
                body .footer-strip ul li:nth-child(1) {
                    background: #c99a2e!important;
                }

                /* Second item */
                body .footer-strip ul li:nth-child(2) {
                    background: #116149 !important;
                }

                body .footer-strip ul li:not(:last-child) {
                    border-right: 1px solid rgb(255 255 255 / 10%);
                }

                body .footer-strip ul li a {
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    padding: 10px;
                    gap: 5px;
                    color: #fff;
                    font-size: 14px;
                    height: 64px;
                    text-transform: uppercase;
                    font-weight: 600;
                    text-decoration: none;
                }

                body .footer-strip ul li a svg {
                    width: 20px;
                    height: 20px;
                }

                body .footer-strip ul li a svg[stroke] {
                    stroke: #fff;
                }

                body .footer-strip ul li a svg[fill] {
                    fill: #fff;
                }

                body .footer-strip ul li a svg path[stroke] {
                    stroke: #fff;
                }

                body .footer-strip ul li a svg path[fill] {
                    fill: #fff;
                }
</style>
</head>

<body>
<!-- Google Tag Manager (noscript) -->
<noscript>
<iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MZWFDTQ4"
height="0" width="0" style="display:none;visibility:hidden"></iframe>
</noscript>
<!-- End Google Tag Manager (noscript) -->
<div class="ty-wrap">
    <div class="ty-card">

        <div class="ty-icon">
            <i class="fas fa-check"></i>
        </div>

        <h1>Thank You!</h1>
        <p class="ty-subtext">Our team is reviewing your requirements. Want an instant demo on WhatsApp?</p>

        <div class="ty-details">
            <h2>Submitted Details</h2>
            <ul>
                <li>
                    <strong>Name</strong>
                    <span><?= isset($formData['full_name']) ? htmlspecialchars($formData['full_name']) : ''; ?></span>
                </li>
                <!--<li><strong>Email:</strong> <?= isset($formData['email']) ? htmlspecialchars($formData['email']) : ''; ?></li>-->
                <li>
                    <strong>Contact Number</strong>
                    <span><?= isset($formData['mobile']) ? htmlspecialchars($formData['mobile']) : ''; ?></span>
                </li>
                <li>
                    <strong>Services Opted</strong>
                    <span><?= isset($formData['service_id']) ? htmlspecialchars($formData['service_id']) : ''; ?></span>
                </li>
            </ul>
        </div>

        <div class="ty-actions">
            <a href="<?php echo $base_url; ?>/e-commerce-development/" class="ty-btn ty-btn-outline">
                Back to Home
            </a>

            <a href="https://wa.me/917068401234?text=Hi,%20I%20just%20submitted%20a%20consultation%20request%20and%20I'd%20like%20an%20instant%20demo."
               target="_blank"
               class="ty-btn ty-btn-whatsapp">
                <i class="fab fa-whatsapp"></i>
                Chat on WhatsApp Now
            </a>
        </div>

    </div>
</div>

<div class="footer">
    <p>📍 India 📞 <a href="tel:+917607770184">+91-7607770184</a> |
       ✉ <a href="mailto:business@webmingo.com">business@webmingo.com</a></p>
    <p>&copy; 2025 Web Mingo IT Solutions Private Limited. All rights reserved.</p>
</div>


<div class="footer-strip">
        <ul>
            <li>
                <a href="tel:+917068401234" onclick="return gtag_report_conversion(this.href);">
                    <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M3.08334 7.26667C4.94871 11.3275 8.26304 14.5457 12.3771 16.2906L12.3896 16.2958L13.1854 16.65C13.677 16.8692 14.229 16.9126 14.7488 16.7728C15.2685 16.633 15.7243 16.3185 16.0396 15.8823L17.3667 14.0458C17.4057 13.9917 17.4225 13.9248 17.4135 13.8587C17.4046 13.7926 17.3707 13.7324 17.3188 13.6906L15.0021 11.8208C14.9748 11.7988 14.9432 11.7825 14.9094 11.7729C14.8756 11.7634 14.8403 11.7608 14.8054 11.7652C14.7706 11.7697 14.737 11.7812 14.7067 11.799C14.6764 11.8168 14.6501 11.8405 14.6292 11.8687L13.7271 13.0854C13.6208 13.229 13.4686 13.3318 13.2957 13.3767C13.1228 13.4216 12.9398 13.4059 12.7771 13.3323C9.69486 11.936 7.22547 9.46661 5.82917 6.38437C5.75554 6.22166 5.73987 6.03863 5.78479 5.86576C5.82971 5.6929 5.93251 5.54065 6.07605 5.43438L7.29168 4.53125C7.31992 4.51037 7.34365 4.484 7.36144 4.45371C7.37923 4.42342 7.39071 4.38985 7.39518 4.35501C7.39966 4.32018 7.39704 4.28479 7.38749 4.25099C7.37794 4.21719 7.36164 4.18567 7.33959 4.15833L5.47084 1.84167C5.42903 1.78972 5.36888 1.75579 5.30279 1.74688C5.23671 1.73796 5.16972 1.75474 5.11563 1.79375L3.26876 3.12708C2.82959 3.44386 2.51366 3.90294 2.37466 4.42629C2.23565 4.94964 2.28215 5.50497 2.50626 5.99792L3.08334 7.26667ZM11.7604 17.726C7.29074 15.8281 3.69022 12.3305 1.66355 7.91771L1.66147 7.91563L1.08438 6.64479C0.710862 5.82337 0.633246 4.89796 0.864722 4.0258C1.0962 3.15364 1.62249 2.38851 2.35417 1.86042L4.20105 0.527084C4.57931 0.254084 5.04783 0.136485 5.51018 0.198493C5.97253 0.2605 6.39351 0.497397 6.68647 0.860417L8.55626 3.17813C8.71056 3.36935 8.82461 3.58979 8.89156 3.82621C8.95851 4.06262 8.97697 4.31014 8.94583 4.55387C8.9147 4.7976 8.83461 5.03252 8.71038 5.24452C8.58615 5.45652 8.42034 5.64121 8.22293 5.7875L7.52501 6.30417C8.70499 8.59202 10.5684 10.4554 12.8563 11.6354L13.374 10.9375C13.5203 10.7402 13.7049 10.5746 13.9168 10.4504C14.1287 10.3263 14.3635 10.2463 14.6071 10.2151C14.8507 10.184 15.0981 10.2024 15.3344 10.2693C15.5707 10.3361 15.7911 10.45 15.9823 10.6042L18.3 12.474C18.6633 12.7669 18.9004 13.1881 18.9624 13.6507C19.0244 14.1133 18.9067 14.5821 18.6333 14.9604L17.3063 16.7979C16.7809 17.5249 16.0215 18.049 15.1553 18.2821C14.2892 18.5153 13.3693 18.4432 12.55 18.0781L11.7604 17.726Z" fill="white"></path>
                    </svg>
                    Call
                </a>
            </li>
            <li>
                <a href="https://wa.me/917068401234?text=Hi,%20I%20want%20a%20free%20consultation!" target="_blank" onclick="return gtag_whatsapp_report_conversion(this.href);">
                    <svg xmlns="https://wa.link/xcbqes" width="25" height="25" viewBox="0 0 25 25" fill="none">
                        <path d="M21.3125 3.63757C20.1665 2.47998 18.8015 1.56216 17.297 0.937638C15.7926 0.313117 14.1789 -0.00560014 12.55 7.4462e-05C5.725 7.4462e-05 0.1625 5.56257 0.1625 12.3876C0.1625 14.5751 0.7375 16.7001 1.8125 18.5751L0.0625 25.0001L6.625 23.2751C8.4375 24.2626 10.475 24.7876 12.55 24.7876C19.375 24.7876 24.9375 19.2251 24.9375 12.4001C24.9375 9.08757 23.65 5.97507 21.3125 3.63757ZM12.55 22.6876C10.7 22.6876 8.8875 22.1876 7.3 21.2501L6.925 21.0251L3.025 22.0501L4.0625 18.2501L3.8125 17.8626C2.78468 16.2213 2.23892 14.3241 2.2375 12.3876C2.2375 6.71257 6.8625 2.08757 12.5375 2.08757C15.2875 2.08757 17.875 3.16257 19.8125 5.11257C20.7719 6.06753 21.5321 7.2034 22.0492 8.45436C22.5664 9.70531 22.83 11.0465 22.825 12.4001C22.85 18.0751 18.225 22.6876 12.55 22.6876ZM18.2 14.9876C17.8875 14.8376 16.3625 14.0876 16.0875 13.9751C15.8 13.8751 15.6 13.8251 15.3875 14.1251C15.175 14.4376 14.5875 15.1376 14.4125 15.3376C14.2375 15.5501 14.05 15.5751 13.7375 15.4126C13.425 15.2626 12.425 14.9251 11.25 13.8751C10.325 13.0501 9.7125 12.0376 9.525 11.7251C9.35 11.4126 9.5 11.2501 9.6625 11.0876C9.8 10.9501 9.975 10.7251 10.125 10.5501C10.275 10.3751 10.3375 10.2376 10.4375 10.0376C10.5375 9.82507 10.4875 9.65007 10.4125 9.50007C10.3375 9.35007 9.7125 7.82507 9.4625 7.20007C9.2125 6.60007 8.95 6.67507 8.7625 6.66257H8.1625C7.95 6.66257 7.625 6.73757 7.3375 7.05007C7.0625 7.36257 6.2625 8.11257 6.2625 9.63757C6.2625 11.1626 7.375 12.6376 7.525 12.8376C7.675 13.0501 9.7125 16.1751 12.8125 17.5126C13.55 17.8376 14.125 18.0251 14.575 18.1626C15.3125 18.4001 15.9875 18.3626 16.525 18.2876C17.125 18.2001 18.3625 17.5376 18.6125 16.8126C18.875 16.0876 18.875 15.4751 18.7875 15.3376C18.7 15.2001 18.5125 15.1376 18.2 14.9876Z" fill="black"></path>
                    </svg>
                    Whatsapp
                </a>
            </li>
        </ul>
    </div>

</body>
</html>