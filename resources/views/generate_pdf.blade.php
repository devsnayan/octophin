<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
</head>

<style>
    @font-face {
        font-family: 'Texturina';
        src: url('https://fonts.googleapis.com/css2?family=Texturina:wght@600&display=swap') format('truetype');
        font-weight: 600;
        font-style: italic;
    }

    *{
        margin: 0;
        padding: 0;
    }
    body{
        margin: 0;
        padding: 0;
        color: #A38257;
        width: 100%;
        /*background-color: #FAF3E1;*/
        background-color: #fff;
        border: 5px solid #A38257;
        margin:10px;
    }
    table{
        width: 100%;
        /*background-color: #FAF3E1;*/
        height: auto;
    }
</style>

<body>
<table>

    <tr>
        <td style="width: 25%; padding: 10px;text-align: left;">
            <h6>Code: {{ $certifiedStudent->unique_id }}</h6>
        </td>

        <td style="width: 50%; padding: 20px; padding-top: 20px!important; text-align: center; font-family: sans-serif; font-size: 25px">
            <h1>Certificate</h1>

            <img width="20" src="{{ $certificateData->certification_title_left_icon }}" alt="">
            <span style="padding-left: 15px; padding-right: 15px; font-family: 'Texturina',sarif">{{ $certificateData->certification_title }}</span>
            <img width="20" src="{{ $certificateData->certification_title_right_icon }}" alt="">
        </td>

        <td style="width: 25%; padding: 10px;text-align: right;">
            <h6>Date: {{ $certifiedStudent->exam_date }}</h6>
        </td>
    </tr>


    <tr>
        <td width="25%"></td>
        <td style="text-align: center">
            <p style="text-transform: uppercase;">This certificate is proudly presented to</p>
        </td>
        <td></td>
    </tr>

    <tr>
        <td width="20%" style="text-align: right; padding-top: 10px;">
            <img width="100" src="{{ $certificateData->student_name_left_icon }}" alt="">
        </td>
        <td width="60%" style="margin: auto; text-align: center; padding-top: 10px;">
            @if( strlen($certifiedStudent->student_name) > 35)
                <span style="font-size: 35px; font-style:italic;">{{ $certifiedStudent->student_name }}</span>
            @else
                <span style="font-size: 60px; font-style:italic;">{{ $certifiedStudent->student_name }}</span>
            @endif
        </td>
        <td width="20%" style="text-align: left; padding-top: 10px;">
            <img width="100" src="{{ $certificateData->student_name_right_icon }}" alt="">
        </td>
    </tr>

    <tr>
        <td width="10%" style="text-align: left; padding-top: 25px; padding-bottom: 20px;">
            <img width="160" src="{{ $certificateData->description_left_icon }}" alt="">
        </td>
        <td width="80%" style="margin-left: 20px; margin-right: 20px;  padding-top: 25px; padding-bottom: 20px; text-align: center;">
            <p style="font-size: 20px">{{ $certificateData->certification_description }}</p>
        </td>
        <td width="10%" style="text-align: right;  padding-top: 25px; padding-bottom: 20px;">
            <img width="160" src="{{ $certificateData->description_right_icon }}" alt="">
        </td>
    </tr>


    <tr>
        <td width="25%" style="text-align: left; padding: 15px; text-align: center; margin-top: 10px;">
            <div class="signature">
                <div class="sig_img">
                    <img src="{{ $certificateData->signature_one_img }}" width="150">
                </div>
                <div class="sig_name" style="border-top: 1px solid #A38257">
                    <div style="text-center">
                        <h4>Md. Jahin Khandakar</h4><br>
                        <span>Founder & President</span><br>
                        <span>Octophin</span><br>
                    </div>
                </div>
            </div>
        </td>

        @if($certificateData->brand_logo_one && $certificateData->brand_logo_two)

            <td width="50%" style="text-align: center; margin-top: 10px;">
                
                <div style="width: 100%;">
                    <img src="{{ $certificateData->brand_logo_one }}" style="width: 50%;">
                    <img src="{{ $certificateData->brand_logo_two }}" style="width: 50%;">
                </div>

            </td>

        @elseif($certificateData->brand_logo_one)

            <td width="50%" style="text-align: center; margin-top: 20px;">
                <div style="display: flex; flex: 50%; justify-content: center;">
                    <img src="{{ $certificateData->brand_logo_one }}" style="width: 50%; justify-content: center;">
                </div>
            </td>

        @elseif($certificateData->brand_logo_two)

            <td width="50%" style="text-align: center; margin-top: 20px;">
                <div style="display: flex; flex: 50%; justify-content: center;">
                    <img src="{{ $certificateData->brand_logo_two }}" style="width: 50%; justify-content: center;">
                </div>
            </td>

        @endif

        <td width="25%" style="text-align: right; padding: 15px; text-align: center; margin-top: 10px;">
                <div class="sig_img">
                    <img src="{{ $certificateData->signature_two_img }}" width="150">
                </div>
                <div class="sig_name" style="border-top: 1px solid #A38257;">
                    <div style="text-center">
                        <h4>Md. Khadamul Islam Rifat</h4><br>
                        <span>Co-founder & Secretary</span><br>
                        <span>Octophin</span><br>
                    </div>
                </div>
        </td>
</table>
</body>
</html>
