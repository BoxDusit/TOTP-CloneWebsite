<?php
include 'otphp/lib/otphp.php';

// Get user account
$useraccount = isset($_POST['user_account']) && !empty($_POST['user_account'])
    ? $_POST['user_account']
    : "";

// ----------------------------------------------------
// SECRET (ต้องเป็น Base32 เท่านั้น)
// ----------------------------------------------------
$secretcode = "JBSWY3DPEHPK3PXP";  // ตัวอย่าง Base32 ที่ถูกต้อง

// สร้าง TOTP object
$totp = new \OTPHP\TOTP($secretcode);

// สร้างลิงก์ QR Code
if (!empty($useraccount)) {
    $chl = $totp->provisioning_uri($useraccount);
}

// ----------------------------------------------------
// CHECK OTP
// ----------------------------------------------------
$otp_result = null;

if (isset($_POST['otp_code'])) {
    $input = trim($_POST['otp_code']);

    // ใช้ verify() แทน now() → รองรับเวลาคลาดเคลื่อน
    $otp_result = $totp->verify($input) ? "success" : "failed";
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in to Chrome</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .qr-container {
            text-align: center;
            margin-top: 2rem;
        }

        .qr-container img {
            max-width: 250px;
            height: auto;
        }

        .otp-success {
            color: #34a853;
            font-size: 14px;
            margin-top: 8px;
        }

        .otp-failed {
            color: #ea4335;
            font-size: 14px;
            margin-top: 8px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="signin-box">

            <!-- LEFT SECTION -->
            <div class="left-section">
                <img class="google-logo"
                    src="https://image.similarpng.com/file/similarpng/original-picture/2020/06/Logo-google-icon-PNG.png">

                <?php if (empty($useraccount)): ?>

                    <h1>Sign in</h1>
                    <p class="subtitle">With your Google Account. This account will be available to other Google apps in the browser.</p>

                <?php else: ?>

                    <h1>Verify your identity</h1>
                    <p class="subtitle">Enter the OTP code from your authenticator app.</p>

                    <p class="subtitle" style="margin-top: 1.5rem;">
                        <b>Account:</b> <?= htmlspecialchars($useraccount) ?>
                    </p>

                    <!-- OTP FORM -->
                    <form method="post" action="" style="margin-top:1rem; max-width:360px;">
                        <input type="hidden" name="user_account" value="<?= htmlspecialchars($useraccount) ?>">

                        <div class="input-wrapper">
                            <input type="text" name="otp_code" placeholder="Enter OTP here" autocomplete="off">
                        </div>

                        <button type="submit" class="next-button" style="margin-top:1rem;">Verify</button>
                    </form>

                    <!-- RESULT -->
                    <?php if ($otp_result === "success"): ?>
                        <p class="otp-success">OTP correct — verification successful.</p>
                    <?php elseif ($otp_result === "failed"): ?>
                        <p class="otp-failed">OTP incorrect — please try again.</p>
                    <?php endif; ?>

                    <!-- Back Button -->
                    <form method="post" style="margin-top:1rem;">
                        <button class="back" name="reset" value="1">Back to Login</button>
                    </form>

                <?php endif; ?>
            </div>

            <!-- RIGHT SECTION -->
            <div class="right-section">

                <?php if (empty($useraccount)): ?>

                    <form id="login_form" method="post" style="margin-bottom: .5rem;">
                        <div class="input-wrapper" style="margin-top:2.5rem;">
                            <label class="input-label">Email or phone</label>
                            
                            <input type="text" name="user_account" required>
                        </div>
                    </form>

                    <a href="#" class="forgot-link">Forgot email?</a>

                    <div class="guest-mode-text">
                        Not your computer? Use Guest mode to sign in privately.
                        <a href="#">Learn more about using Guest mode</a>
                    </div>

                    <div class="button-group" style="margin-top:4rem;">
                        <a href="#" class="create-account">Create account</a>
                        <button class="next-button" onclick="document.querySelector('#login_form').submit();">Next</button>
                    </div>

                <?php else: ?>

                    <div class="qr-container">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=270x270&data=<?= urlencode($chl) ?>">
                    </div>

                <?php endif; ?>
            </div>
        </div>

        <footer>
            <select class="language-select">
                <option>English (United States)</option>
                <option>ไทย</option>
                <option>日本語</option>
                <option>中文</option>
            </select>

            <div class="footer-links">
                <a href="#">Help</a>
                <a href="#">Privacy</a>
                <a href="#">Terms</a>
            </div>
        </footer>
    </div>
</body>

</html>