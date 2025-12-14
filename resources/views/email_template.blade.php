<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fa;
            padding: 20px;
            line-height: 1.6;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }

        .email-header h1 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .email-header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .email-body {
            padding: 30px;
            color: #333333;
        }

        .email-content {
            background-color: #f8f9fa;
            padding: 20px;
            border-left: 4px solid #667eea;
            border-radius: 4px;
            margin: 20px 0;
        }

        .email-meta {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
            font-size: 13px;
            color: #666;
        }

        .email-meta-item {
            padding: 5px 0;
            border-bottom: 1px solid #e9ecef;
        }

        .email-meta-item:last-child {
            border-bottom: none;
        }

        .email-meta-label {
            font-weight: 600;
            color: #495057;
            display: inline-block;
            width: 150px;
        }

        .email-footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #6c757d;
            border-top: 1px solid #e9ecef;
        }

        .email-footer p {
            margin: 5px 0;
        }

        .divider {
            height: 1px;
            background-color: #e9ecef;
            margin: 20px 0;
        }
    </style>
</head>

<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <h1>{{ $subject }}</h1>
            @if(!empty($modul))
                <p>Modul: {{ $modul }}</p>
            @endif
        </div>

        <!-- Body -->
        <div class="email-body">
            <!-- Main Content -->
            <div class="email-content">
                {!! nl2br(e($content)) !!}
            </div>

            <div class="divider"></div>

            <!-- Metadata -->
            <div class="email-meta">
                <div class="email-meta-item">
                    <span class="email-meta-label">Kepada:</span>
                    <span>{{ $emailTo }}</span>
                </div>
                @if(!empty($emailFrom))
                    <div class="email-meta-item">
                        <span class="email-meta-label">Dari:</span>
                        <span>{{ $emailFrom }}</span>
                    </div>
                @endif
                @if(!empty($idPenerimaan))
                    <div class="email-meta-item">
                        <span class="email-meta-label">ID Penerimaan:</span>
                        <span>{{ $idPenerimaan }}</span>
                    </div>
                @endif
                @if(!empty($tanggal))
                    <div class="email-meta-item">
                        <span class="email-meta-label">Tanggal:</span>
                        <span>{{ $tanggal }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <p><strong>Email Otomatis - Sistem Notifikasi</strong></p>
            <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
            <p style="margin-top: 10px; font-size: 11px;">
                &copy; {{ date('Y') }} All rights reserved.
            </p>
        </div>
    </div>
</body>

</html>