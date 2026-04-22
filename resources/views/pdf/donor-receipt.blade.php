<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

    <title>{{$name}} | {{env('APP_NAME')}}</title>
    <!-- Favicons-->
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('favicon.ico')}}">


    <meta name="description" content="{{$date}} " />
    <meta name="title" content="{{$name}} | {{env('APP_NAME')}}" />

    <meta property="og:title" content="{{$name}} | {{env('APP_NAME')}}" />
    <meta property="og:description" content="{{$date}} " />

    <link href="https://fonts.googleapis.com">
    <link href="https://fonts.gstatic.com" crossorigin>
{{--    <link href="https://fonts.googleapis.com/css2?family=Poppins&family=Roboto&display=swap" rel="stylesheet">--}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins&family=Roboto&family=Rubik+Puddles&display=swap" rel="stylesheet">

    <style>
        /*:root {*/
        /*    --red: #8D2B19;*/
        /*    --orange: #E88917;*/
        /*    --creem: #FFF4B4;*/
        /*    --green: #03641E;*/
        /*    --gray: #83817E;*/
        /*    --blue: #3C2C9A;*/
        /*}*/
        @page { margin: 0px; }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            color: #323232;;
        }

        td, img {
            /*border: 1px solid fuchsia;*/
        }

        .signature {
            height:100px;
            padding-top: 0px;
            /*padding-left: 150px;*/
            /*margin-left: 100px;*/
            /*position: absolute;*/
            /*right: 50px;*/
            float: right;
            bottom: 0;
        }

        table {
            width: 100%;
            padding: 10px;
            background-color: #FFF4B4;
            border: 5px solid #8D2B19;
        }
        input {
            font-size: 14px;
        }

        .title {
            font-size: 32px;
            font-weight: 600;
            color: #8D2B19;
        }

        .top-title {
            font-size: 18px;
            font-weight: 600;
            color: #8D2B19;
        }

        .top-title-r {
            font-size: 18px;
            text-align: right;
            font-weight: 600;
            color: #E88917;
        }

        .address {
            color: #3C2C9A;
            font-size: 14px;
            font-weight: 600;
        }

        .logo {
            height: 130px;
        }

        table tr td label {
            font-size: 17px;
            padding-left: 50px;
            /*border: 1px solid gray;*/
            /*background-color: #3C2C9A;*/
        }

        .border-bottom td {
            border-bottom: 2px solid #8D2B19;
            /*margin-bottom: 10px;*/
            /*margin: 0;*/
        }

        .border-bottom-0 {
            border-bottom: none !important;
            /*margin: 0;*/
        }


        .text-red {
            color: #8D2B19 !important;
        }

        .text-green {
            color: #03641E !important;
        }

        .text-blue {
            color: #3C2C9A !important;
        }

        .text-center {
            text-align: center !important;
        }

        .recipient-details {
            border: none;
            background-color: transparent;
            /*border-bottom: 1px solid gray;*/
            padding-left: 5px;
            color: #323232;
            font-weight: bold;
        }

        .ta-r {
            text-align: right;
        }

        .fs-23 {
            font-size: 32px;
        }

        .fs-18 {
            font-size: 18px;
        }

        .pt-10 {
            /*background-color: red;*/
            padding-top: 10px;
        }

        .pt-5 {
            /*padding-top: 5px;*/

        }
        .ml-10 {
            margin-left: 10px;
        }
        .float-r {
            float: right;
            overflow: auto;
            /*height: 100%;*/
        }
    </style>
</head>
<body>

<div class="pdf-wrapper" style="margin-left: 25px">
    <!-- return slip -->


    <!-- return slip end -->

</div>
</body>
</html>
