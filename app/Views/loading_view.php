<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyKPI Track - Loading...</title>
    <style>
        html, body {
            height: 100%;
            margin: 0;
            font-family: Arial, sans-serif;
            overflow: hidden; /* Hide scrollbars */
        }
        .loading-container {
            display: flex;
            flex-direction: column; /* Stacks items vertically */
            justify-content: center;
            align-items: center;
            height: 100%;
            
            /* Use your gradient background */
            background: url('/assets/img/mykpi-bg.jpg') no-repeat center center;
            background-color: #2C4F5A;
            background-size: cover;
        }
        .logo img {
            max-width: 350px;
            height: auto;
            filter: brightness(1.5);
            margin-bottom: 30px; /* More space for the loader */
        }

        /* --- New Loader Styles --- */
        .loader-wrapper {
            width: 300px;
            text-align: center;
        }
        
        /* The "track" for the bar */
        .loading-bar-track {
            width: 100%;
            height: 20px;
            background-color: rgba(0, 0, 0, 0.3); /* Dark transparent track */
            border-radius: 15px;
            border: 2px solid #6CA1A8; /* Teal border */
            box-shadow: 0 0 10px rgba(108, 161, 168, 0.5); /* Teal glow */
            overflow: hidden; /* Clips the fill bar */
        }
        
        /* The "fill" part of the bar */
        .loading-bar-fill {
            width: 0%; /* Starts at 0 */
            height: 100%;
            background-color: #6CA1A8; /* Teal fill color */
            border-radius: 15px;
            transition: width 0.1s ease-out; /* Smooths the fill animation */
            
            /* Pulsing/glowing animation */
            animation: pulse 1.5s infinite;
        }
        
        /* The "Loading... 0%" text */
        .loading-text {
            color: #fff;
            margin-top: 15px;
            font-size: 1.2em;
            text-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
        }

        /* Pulsing animation keyframes */
        @keyframes pulse {
            0% {
                opacity: 1;
                box-shadow: 0 0 15px #6CA1A8;
            }
            50% {
                opacity: 0.8;
                box-shadow: 0 0 25px #8fd0d8;
            }
            100% {
                opacity: 1;
                box-shadow: 0 0 15px #6CA1A8;
            }
        }
        
    </style>
</head>
<body>
    
    <div class="loading-container">
        <div class="logo">
            <img src="/assets/img/mykpi-logo2.png" alt="MyKPI Track Logo">
        </div>
        
        <div class="loader-wrapper">
            <div class="loading-bar-track">
                <div class="loading-bar-fill" id="loading-fill"></div>
            </div>
            <div class="loading-text" id="loading-text">Loading... 0%</div>
        </div>
    </div>

    <script>
        (function() {
            let percentage = 0;
            const fill = document.getElementById('loading-fill');
            const text = document.getElementById('loading-text');
            const totalDuration = 3000; // 3 seconds total
            const intervalTime = 30; // Update every 30ms

            // This interval runs the animation
            const interval = setInterval(function() {
                percentage++;
                
                // Update the bar width and text
                fill.style.width = percentage + '%';
                text.textContent = 'Loading... ' + percentage + '%';

                // When it hits 100, stop the interval
                if (percentage >= 100) {
                    clearInterval(interval);
                    
                    // After it hits 100, wait a tiny bit, then redirect
                    setTimeout(function() {
                        window.location.href = '/login';
                    }, 250); // Wait 0.25s after 100%
                }
            }, intervalTime); // 3000ms / 100% = 30ms per 1%
        })();
    </script>

</body>
</html>