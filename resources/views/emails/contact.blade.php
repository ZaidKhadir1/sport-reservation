<!DOCTYPE html>
<html>
<head>
    <title>Nouveau message de contact</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .info {
            background: white;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .label {
            font-weight: bold;
            color: #667eea;
        }
        .message-box {
            background: white;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #667eea;
            margin-top: 15px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            color: #999;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2><i class="fas fa-calendar-check"></i>  SportReserve</h2>
            <p>Nouveau message de contact</p>
        </div>
        
        <div class="content">
            <h3>Détails du message :</h3>
            
            <div class="info">
                <p><span class="label"><i class="fas fa-users"></i>  Nom :</span> {{ $data['name'] }}</p>
                <p><span class="label"><i class="fas fa-envelope" style="color: #667eea;"></i> Email :</span> {{ $data['email'] }}</p>
                <p><span class="label"><i class="fas fa-sticky-note"></i> Sujet :</span> {{ $data['subject'] }}</p>
            </div>
            
            <div class="message-box">
                <p><span class="label"><i class="fas fa-comment"></i> Message :</span></p>
                <p style="margin-top: 10px;">{{ nl2br(e($data['message_content'])) }}</p>
            </div>
            
            <div class="footer">
                <p>Ce message a été envoyé via le formulaire de contact de SportReserve.</p>
                <p>Veuillez répondre directement à l'expéditeur : {{ $data['email'] }}</p>
            </div>
        </div>
    </div>
</body>
</html>