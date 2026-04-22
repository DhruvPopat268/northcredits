<!DOCTYPE html>
<html>

<head>
    <title>GSTInvoice</title>
    <style>
        @page {
            margin: 0px;
        }

        body {
            font-family: "Arial";
            text-align: justify;
            margin: 50px 30px;

        }

        .left {
            text-align: left;
        }

        .right {
            text-align: right;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 50px;
            margin-bottom: 20px;
        }

        tr,
        td {
            border: 1px solid black;
            padding: 5px;
        }

        .flex-container {
            display: grid;
            grid-template-columns: auto auto;
            justify-content: space-between;
        }

        .flex-container p {
            line-height: 30px;
        }

        .Flex-Container {
            display: grid;
            grid-template-columns: auto auto auto;
            justify-content: space-between;
        }
    </style>
</head>

<body>
<p class="right" style="margin-bottom: 0px;">Original for recipient</p>

<div class="flex-container">
    <div class="left">
        <p><b>Finnovation Tech Solutions Private Limited</b> <br>2nd Floor,No. 16/3, Adarsh Crystal,
            <br>Cambridge Layout, Jogupalya, Bengaluru, <br>Karnataka 560008
        </p>
    </div>
    <div class="right">
        <p><b>Tax Invoice</b> <br>Date: {{$currentDate}} <br>Invoice No: {{$loan['id']}}
        </p>
    </div>
</div>

<h3 style="text-align: center; margin: 0px;">GSTIN No: 29AACCF7831R1ZV</h3>

<div class="flex-container">
    <div class="left">
        <p><b>Details of Receiver (Billed to) :</b> <br>{{$first_name.' '.$last_name}}, <br>Loan ID: {{$loan['transaction_id']}} <br>{{$address_line_1}}, {{$address_line_2}}, {{$city}}
        </p>
    </div>
    <div class="right">
        <p><b>Details of Receiver (Billed to) :</b> <br>{{$first_name.' '.$last_name}}, <br>Loan ID: {{$loan['transaction_id']}}
            <br>Place of Supply: {{$address_line_1}}, {{$address_line_2}}, {{$city}}
        </p>
    </div>
</div>

<div class="Flex-Container">
    <div>
        <p><b>Order No.</b><br> NA
        </p>
        <p><b>Contact</b></p>
    </div>
    <div style="text-align: center;">
        <p><b>Time of Delivery</b><br> NA
        </p>
        <p><b>Your Reference</b></p>
    </div>
    <div class="right">
        <p><b>Terms of Payment</b><br> NA
        </p>
        <p><b>Transporter</b></p><br>
        <p style="margin-top: -35px;"> NA</p>
    </div>
</div>


<div>
    <table>
        <tr>
            <td>Sr. No.</td>
            <td>Description of Service</td>
            <td>SAC code</td>
            <td>Taxable value</td>
            <td colspan="2">CGST</td>
            <td colspan="2">SGST</td>
            <td colspan="2">IGST</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td style="width: 50px;">Rate</td>
            <td>Amt</td>
            <td style="width: 50px;">Rate</td>
            <td>Amt</td>
            <td style="width: 50px;">Rate</td>
            <td>Amt</td>
        </tr>
        <tr>
            <td style="padding-top: 20px; padding-bottom: 20px;">1.</td>
            <td>Onboarding Fees</td>
            <td>997159</td>
            <td>_xxx_</td>
            <td>_xxx_%</td>
            <td>_xxx_</td>
            <td>_xxx_%</td>
            <td>_xxx_</td>
            <td>_xxx_%</td>
            <td>_xxx_</td>
        </tr>
        <tr>
            <td style="padding-top: 20px; padding-bottom: 20px;">2.</td>
            <td>Agreement Fees</td>
            <td>997159</td>
            <td>25</td>
            <td>9%</td>
            <td>0</td>
            <td>9%</td>
            <td>0</td>
            <td>18%</td>
            <td>4.5</td>
        </tr>
        <tr>
            <td colspan="3"> Total</td>
            <td>60</td>
            <td></td>
            <td>0</td>
            <td></td>
            <td>0</td>
            <td></td>
            <td>10.8</td>
        </tr>
        <tr>
            <td colspan="3" style="padding-top: 20px; padding-bottom: 20px;">Total Invoice Value (In figure)</td>
            <td colspan="7">71</td>
        </tr>
        <tr>
            <td colspan="3" style="padding-top: 20px; padding-bottom: 20px;">Total Invoice Value (In words)</td>
            <td colspan="7">seventy-one</td>
        </tr>
        <tr>
            <td colspan="3" style="padding-top: 20px; padding-bottom: 20px;">Amount of Tax subject to Reverse Charges</td>
            <td colspan="7">NO</td>
        </tr>
    </table>


    <p>
        Whether Tax payable under Reverse charge - Yes/No - No
    </p>
    <p>Electronic mode : IMPS</p>
    <p>Payment reference no. : 216515919818</p>

    <p class="right">Signature</p>

    <div class="flex-container">
        <div class="left">
            <p><b>Declaration: All the Details mentioned in the Invoice is True & Correct</b></p>
        </div>
        <div class="right">
            <div class="container" style="width:50%;height: 100%;"></div>
            <p> Name of Signatory : Vivek Veda <br>Designation:Chief Financial Officer
            </p>
        </div>
    </div>
</body>

</html>
