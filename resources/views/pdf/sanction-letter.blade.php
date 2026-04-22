<!DOCTYPE html>
<html>

<head>
    <title>Sanction Letter</title>
    <style>
        @page { margin: 0px; }
        body {
            font-family: "Arial";
            text-align: justify;
            margin: 30px 30px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;
        }

        tr,
        td {
            border: 1px solid black;
            padding-left: 5px;
        }

        .asterisks {
            list-style-type: '*';
        }

        li {
            padding-left: 20px;
            margin-left: -2rem;
            padding-bottom: 5px;
            line-height: 20px;
        }
    </style>
</head>

<body>

<h3 style="text-align: center">CASH LOAN</h3>
<div>
        <span>
            Date: {{$currentDate}}<br/>
            Dear {{$first_name.' '.$last_name}},<br/>
            D/O: {{$address_line_1.' '.$address_line_2.' '.$city}}
        </span>
</div>
<div>
    <p style="margin-bottom: 0px;">
        We refer to your Loan ID. {{!empty($transaction_id) ? $transaction_id : '' }} and are pleased to advise the sanction of the loan as per following terms and conditions:
    </p>
    <table>
        <tr>
            <td style="width: 50%;">Date of Application</td>
            <td>{{$currentDate}}</td>
        </tr>
        <tr>
            <td>Name of the Borrower ("Borrower")</td>
            <td>{{$first_name.' '.$last_name}}</td>
        </tr>
        <tr>
            <td>Name of the Lender</td>
            <td>KrazyBee Services Private Limited</td>
        </tr>
        <tr>
            <td>Name of the Platform</td>
            <td>"KreditBee" (www.kreditbee.in) <br>Operated by Finnovation Tech Solutions Private Limited
            </td>
        </tr>
        <tr>
            <td>Purpose of Loan</td>
            <td>Personal reason</td>
        </tr>
        <tr>
            <td>Loan Amount (INR)</td>
            <td>{{$loan['amount']}}</td>
        </tr>
        <tr>
            <td>Annualized Fixed Rate of Interest: (% Per Annum)</td>
            <td>{{$loan['interest_rate']}}%</td>
        </tr>
        <tr>
            <td>Tenure</td>
            <td>{{$loan['tenure_month']}} months</td>
        </tr>
        <tr>
            <td>No of Instalments</td>
            <td>{{$loan['tenure_month']}}</td>
        </tr>
        <tr>
            <td>Amount of EMI/FMI Payable (INR)</td>
            <td>{{$loan['transfer_to_bank']}}</td>
        </tr>
        <tr>
            <th colspan="2">Fees and Charges (Below charges are exclusive of GST).</th>
        </tr>
        <tr>
            <td>Platform Processing Fees (INR)</td>
            <td>{{$loan['process_fees']}}</td>
        </tr>
        <tr>
            <td>Platform One-Time Onboarding Charges (INR)</td>
            <td>NIL</td>
        </tr>
        <tr>
            <td>Platform Loan Document Signing Charges (INR)</td>
            <td>{{$loan['loan_sign_fees']}}</td>
        </tr>
        <tr>
            <td>Platform Credit Reassessment Fees (INR)</td>
            <td>NIL</td>
        </tr>
        <tr>
            <td>Platform Document Collection Fees (INR)</td>
            <td>NIL</td>
        </tr>
        <tr>
            <td>Platform Full Prepayment/ <br><br>Pre-closure Charges (INR):
            </td>
            <td style="font-size: small;">May be applicable at the discretion of Lender(s). If charged, the prepayment charges shall be levied on the interest chargeable by the Lender(s) and will be equal to the total interest payable on the principal amount being prepaid,
                <br>such interest being calculated for the duration between the date of prepayment and the date on which such interest would have become due and payable under these Disbursement Terms.
            </td>
        </tr>
        <tr>
            <td>Platform Part Prepayment/ <br><br>Pre-closure Charges (INR):
            </td>
            <td style="font-size: small;">May be applicable at the discretion of Lender(s). If charged, the prepayment charges shall be levied on the interest chargeable by the Lender(s) and will be equal to the total interest payable on the principal amount being prepaid,
                <br>such interest being calculated for the duration between the date of prepayment and the date on which such interest would have become due and payable under these Disbursement Terms.
            </td>
        </tr>
        <tr>
            <td>Platform Insurance Premium Charges (INR):</td>
            <td>NIL</td>
        </tr>
        <tr>
            <td>Platform Credit Information Report Charges (INR):</td>
            <td>NIL</td>
        </tr>
        <tr>
            <th>Platform Late Payment Charges (INR):</th>
            <td style="font-size: small;">
                <b>Penalty charges applicable on repayment post due date for each instalment:<br> First Overdue Day penalty charges 2 % of principal overdue*<br> Penalty charges for 2-30 days 0.2 % of principal overdue*<br> Penalty charges for 31-90 days 0.12 % of principal overdue*<br> Overdue interest at an annualized interest rate of 29.95% p.a will be applicable per day on principal overdue<br> *round to nearest rupee</b>
            </td>
        </tr>
        <tr>
            <td>Platform NACH/ECS Dishonor Charges (INR)</td>
            <td>_xxx_</td>
        </tr>
        <tr>
            <td>First EMI/FMI Due date</td>
            <td>{{$loan['loanInstallmentDate']}}</td>
        </tr>
        <tr>
            <td>Validity of the Sanction Letter</td>
            <td>{{$currentDate}}</td>
        </tr>
        <tr>
            <td>Taxes & Levies</td>
            <td>All taxes including goods and services tax, duties and levies as per applicable law pertaining to the transaction (including on the charges mentioned above) whether present or in future to be borne by the Borrower.</td>
        </tr>
    </table>
</div>
<div>
    <ul class="asterisks">
        <li>
            <b>BORROWER CAN RAISE THEIR GRIEVANCE TO THE PLATFORM ON 080-44292200; MON-FRI 10:00 A.M. TO 9:00 P.M. AND SAT-10:00 A.M. TO 7:00 P.M.. BORROWERS CAN ALSO WRITE TO HELP@KREDITBEE.IN FOR THE COMPLAINTS RELATED TO THE LOAN. IN CASE OF UNSATISFACTORY RESOLUTION, BORROWER CAN REFER TO THE GRIEVANCE REDRESSAL POLICY OF PLATFORM ON WWW.KREDITBEE.IN/GRIEVANCE-REDRESSAL OR GRIEVANCE REDRESSAL POLICY OF THE LENDER ON HTTPS://WWW.KBNBFC.IN/GRIEVANCE-POLICY OR CONTACT ON 080-44292555.</b>
        </li>
        <li>Krazybee Fair Practices Code web link for Grievance Redressal Mechanism - https://www.kbnbfc.in/fair-practice-code</li>
        <li>All charges mentioned above will either be payable upfront or deducted from disbursal amount.</li>
    </ul>
    <b>Terms & Conditions:</b>
    <p style="padding-bottom: 0px;">I/We acknowledge that:</p>
    <ul class="asterisks">
        <li>These are the most important terms of the aforesaid Loan, and all other terms and conditions of the Loan shall be as specified in the Disbursement Terms.</li>
        <li>As may be applicable the Platform Processing Fees, Platform One Time Onboarding Fees, Platform One Time Onboarding Charges, Platform Loan Document Signing Charges, Platform Credit Reassessment Fees, Platform Full Prepayment/ Pre-closure Charges, Platform Part Prepayment/ Pre-closure Charges, Platform Late Payment Charges, Document Collection Fees, Platform Credit Information Report Charges, Platform Credit Information Report Charges, Platform NACH/ECS Dishonour Charge along with applicable taxes shall be paid to and collected by the platform- M/s. Finnovation Tech Solutions Private Limited (GST NO - 29AACCF7831R1ZV) ("KreditBee", "Platform"), which is a distinct and separate entity from Krazybee Services Private Limited. The Lender is not liable to collect any such fee & charges and to pay any applicable taxes on the same.
        </li>
        <li>The above charges may be modified by Lender or Platform as the case may be without notice in case prescribed by any of the regulatory authorities and with due notice or intimation in any other scenarios through any of the communication process mentioned in the Disbursement Terms.</li>
        <li>The Lender, at its sole discretion, shall be entitled to revoke this sanction upon occurrence of any of the following events:</li>
        <ul type="circle">
            <li>There is any material change in the purpose for which the Loan has been sanctioned.</li>
            <li>In the sole judgment of Lender, any material facts have been concealed and / or become subsequently known.</li>
            <li>Any statement, declaration, undertaking or disclosure made by, or on behalf of, the Borrower/Customer in the application or otherwise is incorrect, inaccurate, incomplete or misleading.</li>
            <li>There is a default or a breach of the terms and conditions of this Sanction Letter and the Disbursement Terms.</li>
            <li>If there is any bankruptcy or insolvency proceeding filed or admitted against the Borrower/Customer.
            </li>
            <li>Relevant documents are not executed by the Borrower as per Lender's policy and format.</li>
        </ul>
        <li>The Borrower declares that he/she is aware that the sanction letter, Disbursement Terms and other Loan Documents executed or accepted / to be executed or accepted by him/her integrate all the conditions mentioned herein or incidental thereto, and supersede all negotiations or prior writings, except for those provisions specified herein. In the event of any conflict between the terms, conditions and provisions of the sanction letter/ Disbursement Terms /other Transaction Documents executed incidental thereto with the terms mentioned herein, then in such an event the terms, conditions and provisions mentioned in the Disbursement Terms shall prevail.</li>
        <li>Any advance payments made by the Borrower prior to the instalment due dates for whatsoever reasons, shall be given credit to Borrower's loan account. However, adjustments of such advance amount received against installment will be given for such payments only on the instalment due dates. Such advance payments received will not be eligible for any rebate in interest. The Borrower shall be charged rate of Interest for the full Tenure of the Loan including unexpired Tenure of Loan.</li>
        <li>The Borrower declares that he/she can read and understand the terms in English and agrees to receive all documents/ correspondence in English.</li>
        <li>The Borrower understands that the identical products with identical tenor and availed during the same period may attract different interest rates for different borrowers. Interest rates could vary depending upon consideration of all or combination of multiple factors including but not limited to the following: historical performance of similar homogeneous clients; profile of the applicant; repayment track record of the applicant; unsecured loan; loan ticket size; credit rating of the applicant; loan tenor; location delinquency and collection performance; other indebtedness of the applicant.</li>
        <li>The Borrower understands that the Lender have adopted risk-based pricing, which is arrived by considering, broad parameters like the borrowers financial and credit risk profile. Hence, the rates of Interest will be different for different categories of borrowers based on the Interest rate model disclosed in the Interest Rate Policy on the Lender's websites. Further, the Borrower acknowledges and confirms that the Lender shall have the discretion to change prospectively the rate of Interest and other charges applicable to the Loan without seeking any prior consent from the Borrower.</li>
        <li>The sanction of the abovementioned Loan and all the terms and conditions mentioned in this sanction letter are subject to the execution of a Disbursement Terms and other transaction Documents in writing in physical or digital form ("Transaction Documents") as Lender may specify in the prescribed formats. This sanction letter intends to summarize certain basic terms of the Loan and the Disbursement Terms and does not reflect the complete agreement between the Lender and the Borrower in relation to the Loan.</li>
        <li>The Transaction Documents shall contain additional terms and conditions which have not been set out in this sanction letter and the Transaction Documents shall be read together with the terms and conditions specified in this sanction letter.</li>
        <li>Notwithstanding the issuance of this sanction letter and the acceptance thereof, Lender may decide to not disburse the entire or part of the Loan, repudiate and rescind this sanction letter unilaterally without assigning any reasons.</li>
        <li>Disclosure: As a precondition to the Loan to be granted to the Borrower by the Lender, the Borrower by accepting this sanction letter authorizes, consents and agrees for the disclosure and sharing by the Lender of all orany information and data relating to the Borrower to the Reserve Bank of India ("RBI") and/or to the Credit Information Companies (CIC) and/or to any other agency authorized in this behalf by RBI / CIC, to the Lender's professional advisers and consultants, to its affiliates/ subsidiaries, agents, and to its service providers. In case of default in the repayment of the loan/advances/interest on due dates, Lender and/or the RBI / CIC will have an unqualified right to disclose or publish the name of the Borrower as defaulter in such manner and through such medium as the Lender or the RBI in their absolute discretion may think fit.
        </li>
        <li>All correspondence shall be sent to the permanent address provided by the Borrower unless the Borrower has provided any alternate correspondence address. In the event of any change of correspondence address, any change in the job/ profession of the Borrower, the same needs to be intimated by the Borrower to Lender no later than 7 (seven) days. In the event the Borrower is not reachable at his/her correspondence address, all correspondence and interaction will be undertaken at the permanent address provided by the Borrower.</li>
        <li>Confidentiality: This sanction letter and its content are intended for the exclusive use of the Borrower and shall not be disclosed by the Borrower to any person other than the Borrower's legal advisors for the purposes of the proposed transaction unless the prior written consent of the Lender is obtained.</li>
        <li>Representations and Warranties: Usual and customary for transactions of this nature, including but not limited to maintenance of existence; notices of default, material litigation; compliance with applicable laws and decrees; payment of taxes; maintenance and insurance. Further, the Borrower hereby also represents and warrants that he/she is quailed to enter into this sanction letter and the terms and conditions of those Representations and Warranties which are set out in the Transaction Documents.</li>
    </ul>
</div>
<p style="text-align: center ; font-weight: 700;">*** This is a System Generated Sanction letter and does Not Require any Signature***</p>
</body>

</html>
