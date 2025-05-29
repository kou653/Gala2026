<html>

<head>
    <style>
        main {
            display: flex;
            justify-content: center;
        }

        .ticket {
            width: 74%;
            height: 448px;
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
            margin: 60px 0px 0px 150px;
        }

        .owner-name {
            font-size: 37px;
            text-align: center;
            margin-bottom: 110px;
        }

        .ticket-code {
            text-align: center;
            font-size: 32px
        }

        .ticket-qrcode {
            margin-left: 879px;
            height: 214px;
            width: 214px;
            position: absolute;
            top: 115px;
            border: 2px solid rgb(0 0 0);
        }

        .ticket-qrcode img {
            height: 214px;
        }
    </style>
</head>

<body>
    <main>
        <div class="ticket">

            <div class="ticket-owner">
                <div class="owner-name">
                    {{ucfirst($nom)}} <br /> {{ucwords($prenom)}}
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
