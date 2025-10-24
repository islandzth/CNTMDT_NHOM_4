<?php
/**
 * tự động tạo popup trang chủ
 */
function countdown_popup() {
    if (is_front_page() || is_page('trang-chu')) {
        ?>
        <style>
        /* Popup container */
        #countdownPopup {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            justify-content: center;
            align-items: center;
        }

        /* Popup content - Chỉ hình banner, không nền trắng */
        .popup-content {
            background-image: url('https://explorervn.site/wp-content/uploads/2025/10/popup-2.png');
            background-size: contain;
            background-position: center;
            background-repeat: no-repeat;
            width: 600px;
            height: 400px;
            position: relative;
            cursor: pointer;
        }

        /* Link toàn bộ popup */
        .popup-link {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        /* Nút đóng [X] */
        .close-button {
            position: absolute;
            top: -15px;
            right: -15px;
            background: rgba(0, 0, 0, 0.8);
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            z-index: 3;
            font-weight: bold;
        }

        .close-button:hover {
            background: rgba(0, 0, 0, 1);
            transform: scale(1.1);
        }

        /* Nút MUA NGAY - đẩy xuống thấp hơn */
        .buy-now-button {
            position: absolute;
            bottom: 20px; /* Đẩy xuống thấp hơn */
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #ff4444, #ff6b6b);
            color: white;
            padding: 12px 35px;
            border: none;
            border-radius: 25px;
            font-weight: bold;
            font-size: 16px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 2;
            box-shadow: 0 4px 15px rgba(255, 68, 68, 0.4);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-family: 'Roboto', sans-serif;
        }

        .buy-now-button:hover {
            background: linear-gradient(135deg, #ff3333, #ff5555);
            transform: translateX(-50%) scale(1.05);
            box-shadow: 0 6px 20px rgba(255, 68, 68, 0.6);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .popup-content {
                width: 90vw;
                height: 60vw;
                max-width: 500px;
                max-height: 333px;
            }
            
            .close-button {
                top: -10px;
                right: -10px;
                width: 35px;
                height: 35px;
                font-size: 18px;
            }
            
            .buy-now-button {
                bottom: 25px;
                padding: 10px 25px;
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .popup-content {
                width: 95vw;
                height: 63vw;
            }
            
            .close-button {
                top: -8px;
                right: -8px;
                width: 30px;
                height: 30px;
                font-size: 16px;
            }
            
            .buy-now-button {
                bottom: 20px;
                padding: 8px 20px;
                font-size: 13px;
            }
        }

        /* Ẩn các phần không cần thiết */
        .countdown-container {
            display: none !important;
        }

        /* Hiệu ứng xuất hiện */
        @keyframes popupFadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .popup-content {
            animation: popupFadeIn 0.3s ease-out;
        }
        </style>

        <div id="countdownPopup">
            <div class="popup-content">
                <!-- Link click toàn bộ popup dẫn đến shop -->
                <a href="https://explorervn.site/shop/" class="popup-link"></a>
                
                <!-- Nút đóng [X] -->
                <button class="close-button" onclick="closePopup()">×</button>
                
                <!-- Nút MUA NGAY -->
                <a href="https://explorervn.site/shop/" class="buy-now-button" onclick="closePopup()">
                    <strong>MUA NGAY</strong>
                </a>
            </div>
        </div>

        <script>
        function showPopup() {
            document.getElementById('countdownPopup').style.display = 'flex';
            
            // Tự động đóng sau 50 giây
            setTimeout(function() {
                closePopup();
            }, 50000); // 50 giây
        }

        function closePopup() {
            document.getElementById('countdownPopup').style.display = 'none';
        }

        // Close popup when clicking outside content
        window.onclick = function(event) {
            const popup = document.getElementById('countdownPopup');
            if (event.target === popup) {
                closePopup();
            }
        };

        // Đóng popup khi nhấn ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closePopup();
            }
        });

        // Auto show popup after 2 seconds
        setTimeout(showPopup, 2000);
        </script>
        <?php
    }
}

add_action('wp_footer', 'countdown_popup');
