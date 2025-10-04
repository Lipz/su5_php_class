<?php 
  session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f8ff;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        
        .container {
            background-color: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            width: 90%;
            max-width: 480px;
            padding: 40px 30px;
            text-align: center;
        }
        
        .logo {
            margin-bottom: 20px;
            color: #4361ee;
            font-size: 42px;
        }
        
        h1 {
            color: #2d3748;
            margin-bottom: 12px;
            font-weight: 600;
        }
        
        .subtitle {
            color: #718096;
            margin-bottom: 32px;
            font-size: 16px;
        }
        
        .otp-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            gap: 10px;
        }
        
        .otp-input {
            height: 60px;
            width: 50px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            color: #2d3748;
            background-color: #f8fafc;
            transition: all 0.2s ease;
        }
        
        .otp-input:focus {
            border-color: #4361ee;
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
            background-color: white;
        }
        
        .otp-input.filled {
            border-color: #a3bffa;
            background-color: #edf2ff;
        }
        
        .otp-input.error {
            border-color: #fc8181;
            background-color: #fff5f5;
        }
        
        .error-message {
            color: #e53e3e;
            font-size: 14px;
            text-align: center;
            margin-top: 8px;
            min-height: 20px;
            visibility: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }
        
        .error-message.visible {
            visibility: visible;
        }
        
        .verify-button {
            width: 100%;
            padding: 16px;
            background-color: #4361ee;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-top: 10px;
        }
        
        .verify-button:hover {
            background-color: #3a56d4;
        }
        
        .verify-button:disabled {
            background-color: #cbd5e0;
            cursor: not-allowed;
        }
        
        .timer {
            color: #718096;
            margin-top: 20px;
            font-size: 14px;
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 30px 20px;
            }
            
            .otp-input {
                width: 45px;
                height: 55px;
                font-size: 22px;
            }
            
            h1 {
                font-size: 24px;
            }
        }

        .shake {
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-5px); }
            40%, 80% { transform: translateX(5px); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <i class="fas fa-lock"></i>
        </div>
        <form method="POST" action="core/function.php">
        <h1>Verify Your Identity</h1>
        <p class="subtitle">Enter the 6-digit code sent to your device</p>
        
        <div class="otp-container">
            <input type="hidden" name="email" value="<?=$_SESSION['email'] ?>">
            <input name="code-1" type="text" class="otp-input" maxlength="1" data-index="0" inputmode="numeric">
            <input name="code-2" type="text" class="otp-input" maxlength="1" data-index="1" inputmode="numeric">
            <input name="code-3" type="text" class="otp-input" maxlength="1" data-index="2" inputmode="numeric">
            <input name="code-4" type="text" class="otp-input" maxlength="1" data-index="3" inputmode="numeric">
            <input name="code-5" type="text" class="otp-input" maxlength="1" data-index="4" inputmode="numeric">
            <input name="code-6" type="text" class="otp-input" maxlength="1" data-index="5" inputmode="numeric">
        </div>
        
        <div class="error-message" id="errorMessage">
            <i class="fas fa-exclamation-circle"></i>
            <span>Invalid code. Please try again.</span>
        </div>
        
        <button class="verify-button" id="verifyButton" disabled name="confirmation">Verify</button>
        
        <div class="timer" id="timer">Code expires in 04:59</div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const otpInputs = document.querySelectorAll('.otp-input');
            const verifyButton = document.getElementById('verifyButton');
            const errorMessage = document.getElementById('errorMessage');
            const timerElement = document.getElementById('timer');
            
            // Predefined OTP for demonstration (in a real app, this would come from your backend)
            const correctOTP = '123456';
            
            // Timer functionality
            let timeLeft = 5 * 60; // 5 minutes in seconds
            const timerInterval = setInterval(updateTimer, 1000);
            
            function updateTimer() {
                if (timeLeft <= 0) {
                    clearInterval(timerInterval);
                    timerElement.textContent = "Code has expired";
                    timerElement.style.color = "#e53e3e";
                    return;
                }
                
                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;
                timerElement.textContent = `Code expires in ${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                timeLeft--;
            }
            
            // Function to move to next input
            function moveToNextInput(currentInput) {
                const nextInput = currentInput.nextElementSibling;
                if (nextInput && currentInput.value) {
                    nextInput.focus();
                }
                
                // Check if all inputs are filled to enable the verify button
                checkAllInputsFilled();
            }
            
            // Function to move to previous input on backspace
            function moveToPrevInput(currentInput) {
                const prevInput = currentInput.previousElementSibling;
                if (prevInput && !currentInput.value) {
                    prevInput.focus();
                }
            }
            
            // Check if all OTP inputs are filled
            function checkAllInputsFilled() {
                const allFilled = Array.from(otpInputs).every(input => input.value.length === 1);
                verifyButton.disabled = !allFilled;
                
                // Update input styles
                otpInputs.forEach(input => {
                    if (input.value) {
                        input.classList.add('filled');
                        input.classList.remove('error');
                    } else {
                        input.classList.remove('filled');
                    }
                });
            }
            
            // Add event listeners to all OTP inputs
            otpInputs.forEach(input => {
                input.addEventListener('input', function(e) {
                    // Allow only numbers
                    const value = e.target.value;
                    if (!/^\d*$/.test(value)) {
                        e.target.value = value.replace(/[^\d]/g, '');
                        return;
                    }
                    
                    // Automatically move to next input when a digit is entered
                    if (value.length === 1) {
                        moveToNextInput(e.target);
                    }
                    
                    // Clear error message when user starts typing
                    errorMessage.classList.remove('visible');
                    otpInputs.forEach(input => input.classList.remove('error'));
                });
                
                input.addEventListener('keydown', function(e) {
                    // Handle backspace key
                    if (e.key === 'Backspace') {
                        if (!e.target.value) {
                            moveToPrevInput(e.target);
                        } else {
                            e.target.value = '';
                            e.target.classList.remove('filled');
                            checkAllInputsFilled();
                        }
                    }
                    
                    // Handle paste event
                    if (e.key === 'v' && (e.ctrlKey || e.metaKey)) {
                        setTimeout(() => {
                            const pastedData = e.target.value;
                            if (pastedData.length > 1) {
                                // When pasting multiple digits, distribute them to inputs
                                const digits = pastedData.split('').slice(0, 6);
                                digits.forEach((digit, index) => {
                                    if (otpInputs[index]) {
                                        otpInputs[index].value = digit;
                                        otpInputs[index].classList.add('filled');
                                    }
                                });
                                
                                // Focus the last filled input
                                const lastFilledIndex = Math.min(digits.length, 5);
                                if (otpInputs[lastFilledIndex]) {
                                    otpInputs[lastFilledIndex].focus();
                                }
                                
                                checkAllInputsFilled();
                            }
                        }, 0);
                    }
                });
                
                input.addEventListener('focus', function() {
                    this.classList.add('filled');
                });
            });
            
            // Verify button click handler
            verifyButton.addEventListener('click', function() {
                const enteredOTP = Array.from(otpInputs).map(input => input.value).join('');
                
                if (enteredOTP === correctOTP) {
                    // Success - in a real app, you would submit the form or redirect
                    alert('Verification successful! You will be redirected shortly.');
                    // Simulate redirect after successful verification
                    verifyButton.disabled = true;
                    verifyButton.textContent = 'Verifying...';
                    setTimeout(() => {
                        verifyButton.textContent = 'Redirecting...';
                        // Here you would typically redirect the user or perform other actions
                    }, 1500);
                } else {
                    // Show error message
                    errorMessage.classList.add('visible');
                    
                    // Add error styling to inputs
                    otpInputs.forEach(input => {
                        input.classList.add('error');
                        input.classList.remove('filled');
                    });
                    
                    // Shake animation for error indication
                    document.querySelector('.otp-container').classList.add('shake');
                    setTimeout(() => {
                        document.querySelector('.otp-container').classList.remove('shake');
                    }, 500);
                    
                    // Clear all inputs and focus the first one
                    setTimeout(() => {
                        otpInputs.forEach(input => input.value = '');
                        otpInputs[0].focus();
                        verifyButton.disabled = true;
                    }, 500);
                }
            });
            
            // Auto-focus first input on page load
            otpInputs[0].focus();
        });
    </script>
</body>
</html>
