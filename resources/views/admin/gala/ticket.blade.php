<html>

<head>
    <style>
        main {
            display: flex;
            justify-content: center;
        }

        .ticket {
            width: 100%;
            height: 281px;
            display: inline-block;
            background-color: #000;
            color: #fff;
            border-radius: 10px;
            background-image: url(ticket.png);
            background-size: contain;
background-repeat: no-repeat;
background-position: center;
            position: relative;
        }

        .ticket-owner {
            margin: 60px 0px 0px 100px;
        }

        .owner-name {
            font-size: 28px;
            text-align: center;
            margin-bottom: 70px;
        }

        .ticket-code {
            text-align: center;
            font-size: 16px
        }

        .ticket-qrcode {
            margin-left: 560px;
            height: 120px;
            width: 120px;
            position: absolute;
            top: 85px;
            border: 2px solid rgb(0 0 0);
        }

        .ticket-qrcode img {
            height: 120px;
        }
    </style>
</head>

<body>
    <main>
        <div class="ticket">

            <div class="ticket-owner">
                <div class="owner-name">
                    {{ucfirst($nom)}} {{ucwords($prenom)}}
                </div>
                <div class="ticket-code">
                    N°{{ $identifiant }}
                </div>
            </div>

            <div class="ticket-qrcode">
                <img src="data:image/png;base64, {!! $qr_code !!}">
            </div>
    </main>
</body>

</html>
