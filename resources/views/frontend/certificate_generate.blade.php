<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Texturina:wght@600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Yellowtail&display=swap" rel="stylesheet">
    <style>
        *{
            margin: 0;
            padding: 0;
        }
        .container{
            width: 80%;
            margin: auto;
        }
        .main_body{
            background-color: #FAF3E1;
            border: 30px solid transparent;
            border-image-source: url(public/frontend/certificate/7.png);
            border-image-slice: 50;
            border-image-repeat: round;
        }
        .inner_section{
            border: 1px solid #A4702B;
            padding: 10px;
        }
        .certificate_header{
            display: flex;
            flex-wrap: wrap;
            flex: 100%;
            text-align: center;
            color: #A38257;
            vertical-align: middle;
        }
        .certificate_header .code, .certificate_header .date{
            flex: 25%;
            justify-content: center;
            align-items: center;
            align-content: center;
        }
        .certificate_header .heading{
            flex: 50%;
            font-family:'Texturina', serif;
            font-size: 25px;
        }
        .certificate_header .heading .heading_of_application{
            display: flex;
            flex: 90%;
            justify-content: center;
        }
        .certificate_header .heading .heading_of_application img{
            width: 50px;
        }
        .certificate_header .heading .certification_name{
            margin-left: 30px;
            margin-right: 30px;
        }
        .certificate_header .heading .certificate_present_to{
            text-transform: uppercase;
            font-size: 14px;
        }
        .certificate_holder{
            display: flex;
            flex: 100%;
            justify-content: center;
        }
        .certificate_holder img {
            width: 100px;
            height: 100px;
        }
        .certificate_holder span{
            width: 60%;
            text-align: center;
            color: #A4702B;
            font-family: 'Yellowtail', cursive;
            font-size: 70px;
        }
        .certification_desc {
            margin-top: 50px;
            display: flex;
            flex: 100%;
            justify-content: center;
        }
        .certification_desc p{
            width: 85%;
            text-align: center;
            color: #A4702B;
            font-size: 15px;
        }
        .certification_desc img{
            width: 160px;
            height: 160px;
        }
        .signature_and_logo{
            display: flex;
            flex: 100%;
            margin-top: 50px;
            margin-left: 20px;
            margin-right: 20px;
            justify-content: space-around;
        }
        .signature_and_logo .signature{
            flex: 15%;
        }
        .signature .signature_img img{
            height: 50px;
            margin-left: 50px;
        }
        .signature_and_logo .signature .designation{
            text-align: center;
            color:#A4702B;
            border-top: 1px solid gray;
        }
        .signature_and_logo .logo{
            flex: 50%;
            display: flex;
            justify-content: center;
        }
        .signature_and_logo .logo img{
            width: 45%;
            justify-content: center;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="main_body">
        <div class="inner_section">
            <div class="certificate_header">
                <div class="code">
                    <h6>Code: 1236547</h6>
                </div>
                <div class="heading">
                    <h1>Certificate</h1>
                    <div class="heading_of_application">
                        <img src="{{ asset('frontend/certificate/shell_02.png') }}">
                        <span class="certification_name">of Application</span>
                        <img src="{{ asset('frontend/certificate/shell_02.png') }}">
                    </div>

                    <p class="certificate_present_to">This certificate is proudly presented to</p>
                </div>
                <div class="date">
                    <h6>Date: 12/36/47</h6>
                </div>
            </div>

            <div class="certificate_holder">
                <img src="{{ asset('frontend/certificate/snail.png') }}">
                <span>Jahin Khandakar</span>
                <img src="{{ asset('frontend/certificate/shell.png') }}">
            </div>

            <div class="certification_desc">
                <img src="{{ asset('frontend/certificate/jellyfish.png') }}">
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                    tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
                    quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
                    consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
                    cillum dolore eu fugiat nulla pariatur.</p>
                <img src="{{ asset('frontend/certificate/octopus.png') }}">
            </div>

            <div class="signature_and_logo">
                <div class="signature">
                    <div class="signature_img">
                        <img src="{{ asset('frontend/certificate/signature.png') }}">
                    </div>
                    <div class="designation">
                        <h4>Designation Name</h4>
                    </div>
                </div>

                <div class="logo">
                    <img src="{{ asset('frontend/certificate/logo.png') }}">

                    <!-- <img src="logo.png"> -->

                </div>

                <div class="signature">
                    <div class="signature_img">
                        <img src="{{ asset('frontend/certificate/signature.png') }}">
                    </div>
                    <div class="designation">
                        <h4>Designation Name</h4>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>

