<div class="footer">
    <div class="footer-content">
        <div class="footer-left">
            <span class="copyright">
                © {{ date('Y') }} <strong>Texas Travel & Tourism</strong>. All rights reserved.
            </span>
        </div>
        <div class="footer-right">
            <span class="developer">
                Developed with <i class="fas fa-heart"></i> by <a href="#">Shaiyyan As</a>
            </span>
            <span class="version">v1.0.0</span>
        </div>
    </div>

    <style>
        .content-body {
            min-height: calc(100vh - 120px) !important; /* Forces footer to bottom on short pages */
        }

        .footer {
            background: #fff;
            border-top: 1px solid #f0f0f0;
            padding: 0;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 24px;
            flex-wrap: wrap;
            gap: 8px;
        }

        .footer-left .copyright {
            font-size: 12px;
            color: #6b7280;
        }

        .footer-left .copyright strong {
            color: #374151;
            font-weight: 600;
        }

        .footer-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .footer-right .developer {
            font-size: 12px;
            color: #9ca3af;
        }

        .footer-right .developer i {
            color: #ef4444;
            font-size: 10px;
            animation: heartbeat 1.5s ease-in-out infinite;
        }

        .footer-right .developer a {
            color: #886CC0;
            text-decoration: none;
            font-weight: 500;
        }

        .footer-right .developer a:hover {
            text-decoration: underline;
        }

        .footer-right .version {
            font-size: 10px;
            color: #9ca3af;
            background: #f3f4f6;
            padding: 3px 8px;
            border-radius: 4px;
            font-family: 'Monaco', 'Menlo', monospace;
        }

        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }

        @media (max-width: 576px) {
            .footer-content {
                flex-direction: column;
                text-align: center;
                padding: 10px 16px;
            }

            .footer-right {
                justify-content: center;
            }
        }
    </style>
</div>