<!DOCTYPE html>
<html>

<head>
    <title>Loan Agreement</title>
    <style>
        @page { margin: 0px; }
        .page-break { page-break-before: always; }
        body {
            font-family: "Arial";
            text-align: justify;
            padding: 0px 32px;
        }

        p,
        li {
            line-height: 200%;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        table th,
        td {
            padding: 5px 8px;
            border: 1px solid black;
        }

        ol li {
            padding-bottom: 5px;
            margin-left: -1rem;
        }

        ul.dash {
            list-style: none;
            margin-left: 0;
            padding-left: 1em;
        }

        ul.dash > li:before {
            display: inline-block;
            content: "-";
            width: 1em;
            margin-left: 15px;

        }

        img {
            margin: 42px 8px;
        }


        .fontSize {
            font-size: small;
        }

        h4 {
            text-align: center;
            font-weight: bold;
        }

        .fw {
            font-weight: bold;
        }

        .MarginClass {
            margin-left: -2rem;
        }
        .mt-1 {
            margin-top: 10px;
        }
    </style>
</head>

<body>

<!--FirstDiv-->
<div>
    <h4>
        <u> DISBURSEMENT TERMS</u>
    </h4>
    <h4>
        <u> CUSTOMER INFORMATION</u>
    </h4>
    <div>
        <table>
            <tr>
                <th>PARTICULARS</th>
                <th>DETAILS</th>
            </tr>
            <tr>
                <th>ACCOUNT TYPE/PURPOSE:</th>
                <td>Personal</td>
            </tr>
            <tr>
                <th>NAME:</th>
                <td>{{$first_name.' '.$last_name}}</td>
            </tr>
            <tr>
                <th>FATHER/SPOUSE NAME:</th>
                <td>{{$father_name}}</td>
            </tr>
            <tr>
                <th>DATE OF BIRTH:</th>
                <td>{{$birth_date}}</td>
            </tr>
            <tr>
                <th>GENDER:</th>
                <td>{{$gender}}</td>
            </tr>
            <tr>
                <th>MARITAL STATUS:</th>
                <td>{{$marital_status}}</td>
            </tr>
            <tr>
                <th>OCCUPATION:</th>
                <td>{{$lu_profession}}</td>
            </tr>
            <tr>
                <th>NATIONALITY:</th>
                <td>INDIAN</td>
            </tr>
            <tr>
                <th>RESIDENTIAL STATUS:</th>
                <td>INDIAN</td>
            </tr>
            <tr>
                <th>PAN:</th>
                <td>{{$pan_number}}</td>
            </tr>
            <tr>
                <th>PROOF OF ADDRESS/IDENTITY:</th>
                <td>DIGIAADHAAR</td>
            </tr>
            <tr>
                <th>ADDRESS TYPE:</th>
                <td>PERMANENT</td>
            </tr>
            <tr>
                <th rowspan="3">ADDRESS:</th>
                <td>
                    {{$address_line_1}}
                </td>

            <tr>
                <td>
                    {{$address_line_2}}
                </td>
            </tr>
            <tr>
                <td>
                    {{$city}}
                </td>
            </tr>


{{--            <tr>--}}
{{--                <th rowspan="4">COMMUNICATION ADDRESS:</th>--}}
{{--                <td>--}}
{{--                    D/O: Rajendra Kumar, village sadeensar, Sadeensar--}}
{{--                </td>--}}
{{--            <tr>--}}
{{--                <td>--}}
{{--                    Sikar, Rajasthan,--}}
{{--                </td>--}}
{{--            </tr>--}}
{{--            <tr>--}}
{{--                <td>--}}
{{--                    Sikar 332305--}}

{{--                </td>--}}
{{--            </tr>--}}
{{--            <tr>--}}
{{--                <td>--}}
{{--                    RAJASTHAN--}}
{{--                </td>--}}
{{--            </tr>--}}

            <tr>
                <th>PHONE NUMBER:</th>
                <td>{{$phone}}</td>
            </tr>
            <tr>
                <th>EMAIL:</th>
                <td>{{$email}}</td>
            </tr>
            <tr>
                <th>NAME OF BANK:</th>
                <td>{{!empty($bankDetails['bank_name']['name']) ? $bankDetails['bank_name']['name'] : ''}}</td>
            </tr>
            <tr>
                <th>BANK A/C NO:</th>
                <td>{{$bankDetails['account_number']}}</td>
            </tr>
            <tr>
                <th>IFSC:</th>
                <td>{{$bankDetails['ifsc_code']}}</td>
            </tr>
            <tr>
                <th colspan="2">RELATED PERSON TO BE CONTACTED WHEN BORROWER IS UNREACHABLE</th>
            </tr>
            <tr>
                <th>NAME OF RELATED PERSON:</th>
                <td>{{$family_name}}</td>
            </tr>
            <tr>
                <th>PHONE NUMBER OF RELATED PERSON:</th>
                <td>{{$family_phone}}</td>
            </tr>
        </table>
    </div>
</div>
<!--FirstDiv Completed-->

<!-- SecondDiv-->
<div>
    <h4>CUSTOMER IDENTIFICATION NUMBER</h4>
    <div>
        <table>
            <tr>
                <th>S. No.</th>
                <th>Particulars</th>
                <th>Details</th>
            </tr>
            <tr>
                <th>1</th>
                <th>LOAN ID/ SERIAL ID</th>
                <td>{{$loan['transaction_id']}}</td>
            </tr>
            <tr>
                <th>2</th>
                <th>CITY</th>
                <td>{{$city}}</td>
            </tr>
        </table>
{{--        xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx--}}
    </div>
    <div>
        <p>
            I hereby acknowledge that I have read, understood and accepted the terms & conditions of the loan ("Loan") as sanctioned by the following lenders:
        </p>
        <ol type="i">

            <li>
                PayU Finance India Private Limited a company incorporated under the Companies Act, 1956 (CIN: U65910MH1992PTC068664) having its registered office at:Empresa Building, Office No. 102, First Floor, , Second Road, Khar West, Mumbai - 400052 and its corporate office at: , and registered with Reserve Bank of India as a Non-Banking Financial Company (NBFC), bearing Registration No: 13.00127 dated 21.02.2019. Website:
                <https://www.payufin.in /> ("Lender-1"); and
            </li>
            <li>
                Krazybee Services Private Limited, a company incorporated under the Companies Act, 2013 (CIN: U65100KA2016PTC086990) having its registered office at 3rd Floor, No. 128/9, Maruthi Sapphire, HAL Airport Road, Murgesh Palya, Bangalore, Karnataka -560017 and registered with the Reserve Bank of India as a Non-Banking Financial Company (NBFC) bearing Registration No: N 02.00281 dated 25.05.2017. Website: https://www.kbnbfc.in/ ("Lender-2")
            </li>

        </ol>
        <p>
            (hereinafter jointly referred to as "Co-Lenders") as per their respective internal policies, procedures and applicable law, as specified below:
        </p>
    </div>
    <h4>SUMMARY OF LOAN TERMS ("LOAN SUMMARY")</h4>
    <div>
        <table>
            <tr>
                <th style="width: 50%;">PARTICULARS</th>
                <th>DETAILS</th>
            </tr>
            <tr>
                <th>Lenders:</th>
                <td>
                    Lender 1: PayU Finance India Private Limited
                    <br/> Lender 2: Krazybee Services Private Limited
                </td>
            </tr>
            <tr>
                <th>Platform:</th>
                <td>
                    "Northcredits" (www.Northcredits.in) Operated by<br/> Finnovation Tech Solutions Private Limited
                </td>
            </tr>
            <tr>
                <th>Loan Amount (INR):</th>
                <td>Lender 1: {{$loan['amount']}}
{{--                    <br>Lender 2: 150--}}
                </td>
            </tr>
            <tr>
                <th>Annualised Fixed Rate of Interest:(% Per Annum)</th>
                <td>{{$loan['amount']}}%</td>
            </tr>
            <tr>
                <th>Processing Fee</th>
                <td>Lender 1: {{$loan['process_fees']}}
{{--                    <br>Lender 2: NIL--}}
                </td>
            </tr>
            <tr>
                <th>Tenure</th>
                <td>{{$loan['tenure_month']}} months</td>
            </tr>
            <tr>
                <th>Number of installments</th>
                <td>{{$loan['tenure_month']}}</td>
            </tr>
            <tr>
                <th>Amount of EMI/FMI Payable (INR)</th>
                <td>
                    Lender 1: {{$loan['amount']}}
                    <br> Lender 2: {{$loan['total_interest']}}
                    <br>Total ({{$loan['amount']}}+{{$loan['total_interest']}})=INR.{{$loan['total_pay_amount']}}
                </td>
            </tr>
            <tr>
                <th>Purpose of Loan:</th>
                <td>{{$loan['loan_purpose_title']}}</td>
            </tr>
            <tr>
                <th colspan="2">Fees and Charges (Below charges are exclusive of GST).</th>

            </tr>
            <tr>
                <th>Platform One Time Onboarding Charges (INR):</th>
                <td>_xxx_</td>
            </tr>
            <tr>
                <th>Platform Loan Document Signing Charges (INR):</th>
                <td>{{$loan['loan_sign_fees']}}</td>
            </tr>
            <tr>
                <th>Platform Credit Reassessment Fees (INR)</th>
                <td>NIL</td>
            </tr>
            <tr>
                <th>Platform Document Collection Fees (INR)</th>
                <td>NIL</td>
            </tr>
            <tr>
                <th>Platform Full Prepayment/<br>Pre-closure Charges (INR):</th>
                <td>N/A</td>
            </tr>
            <tr>
                <th>Platform Part Prepayment/<br>Pre-closure Charges (INR):</th>
                <td>N/A</td>
            </tr>
            <tr>
                <th>Platform Insurance Premium Charges:</th>
                <td>{{$loan['insurance_premium']}} (inclusive of GST)</td>
            </tr>
            <tr>
                <th>Platform Credit Information Report Charges (INR)</th>
                <td>NIL</td>
            </tr>
            <tr>
                <th>Platform Late Payment Charges/ Penalty Interest Charges:</th>
                <td class="fontSize">
                    Penalty charges applicable on repayment post due date for each instalment:<br> First Overdue Day penalty charges 2 % of principal overdue*
                    <br>Penalty charges for 2-30 days (on a per day basis) 0.2 % of principal overdue*
                    <br>Penalty charges for 31-90 days (on a per day basis) 0.12 % of principal overdue* *round to nearest rupee
                </td>
            </tr>
            <tr>
                <th>Platform NACH/ECS Dishonour Charge(INR)</th>
                <td>_xxx_</td>
            </tr>
            <tr>
                <th>Banking Details for disbursal of Loan:</th>
                <td>As specified in the Customer Information section above.</td>
            </tr>
            <tr>
                <th>Taxes & Levies</th>
                <td>
                    All taxes including goods and services tax, duties, cess and levies as per applicable law pertaining to the transaction (including on the charges mentioned above) whether present or in future to be borne by the Borrower.
                </td>
            </tr>
        </table>
    </div>
</div>
<!--Second Div Completed-->

<!--Third Div-->
<div>
    <p>I agree to submit the following documents for availing of Loan:</p>
    <div>
        <table>
            <tr>
                <td>1</td>
                <td>PAN Card or Form 60</td>
                <td>PAN</td>
            </tr>
            <tr>
                <td>2</td>
                <td>
                    Passport/Voter ID/Masked Aadhaar/Driver License/Paperless Aadhaar
                </td>
                <td>digiAadhaar</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Last 3 months bank statements or other income proof</td>
                <td></td>
            </tr>
            <tr>
                <td>4</td>
                <td>Any other document requested by the Co-Lenders</td>
                <td>NA</td>
            </tr>
        </table>
    </div>
    <h4>CUSTOMER ACKNOWLEDGMENT:</h4>
    <div>
        <ol type="i">
            <li>
                I acknowledge, understand and agree that the Co-Lenders have adopted risk-based pricing, which is arrived at by taking into account, broad parameters like the customers' financial and credit profile and presently, my financial and credit profile.
            </li>
            <li>
                I also understand all the terms listed above along with certain fees/ charges (as may be applicable) apply for the said Loan from the Co-Lenders.
            </li>
            <li>
                I further understand and acknowledge that as may be applicable, the Platform One Time Onboarding Charges, Platform Loan Document Signing Charges, Platform Credit Reassessment Fees, Platform Full Prepayment/ Pre-closure Charges, Platform Part Prepayment/ Pre-closure Charges, Platform Late Payment Charges, Platform Document Collection Fees, Platform NACH/ECS Dishonour Charge, along with applicable taxes, shall be collected by the Platform - Finnovation Tech Solutions Private Limited (GST NO- 29AACCF7831R1ZV) ("Platform") which is a distinct and separate entity from the Co-Lenders.
            </li>
            <li>
                I am aware that the Co-Lenders' Processing Fees and applicable taxes are non-refundable. The Co-Lenders are not liable to collect any such fee & charges (except Processing Fees) and to pay any applicable taxes on the same.
            </li>
        </ol>
    </div>
    <div>
        <p class="fw">
            Consent of customer for submission of copy of Aadhaar (applicable only in the event of a customer/guarantor submitting a copy of Aadhaar card as an identity/address proof):
        </p>
        <p>
            I, being a major and eligible to contract under Applicable Laws, hereby submit voluntarily, at my own discretion, the physical copy of Aadhaar letter (after redacting or blacked out Aadhaar number) or downloaded Aadhaar (e-Aadhaar) or Aadhaar secure Quick Response (QR) code or offline electronic Aadhaar XML document as issued by Unique Identification Authority of India (UIDAI) to the Co-Lenders, for the purpose of establishing my identification/ address proof, in my individual capacity and hereby consent to the Co-Lenders for offline verification of my Aadhaar, without authentication, to establish its genuineness through such offline verification mode acceptable as per UIDAI or under any statute/act or law, from time to time. The consent and purpose of collecting Aadhaar has been explained to me. The Co-Lenders have informed me that my demographic information and any other information submitted to the Co-Lenders herewith for offline verification shall not be used for any purpose other than for the purpose of verification, or as per the requirements of law.
        </p>
        <p>
            I further confirm that the Co-Lenders have further informed me about the following:
        </p>
        <ul class="dash">
            <li>
                nature of information that will be shared on submission of Aadhaar,
            </li>
            <li>
                the uses to which such information received during offline verification may be put to,
            </li>
            <li>
                Aadhaar number or biometric information will not be collected, used or stored by the Co-Lenders,
            </li>

            <li>
                Aadhaar number has been redacted or blacked out by me through appropriate means,
            </li>

            <li>this consent will be stored with the Co-Lenders.</li>
        </ul>
        <p>
            I further agree that I have been sufficiently informed by the Co-Lenders about other alternative documents that can be submitted for establishing proof of identification and address.
        </p>
        <p>
            I hereby declare that all the information voluntarily furnished by me is true, correct and complete in all aspects. I will not hold the Co-Lenders or any of their directors, officers, employees, agents, service providers etc. responsible and shall keep each of them indemnified for loss, cost, expense, etc. incurred by them, in case any incorrect information is provided or furnished by me to Co-Lenders and/or their services providers.
        </p>
    </div>
    <div>
        <p class="fw">SELF-DECLARATION AND UNDERTAKING:</p>
        <ol type="1">
            <li>
                I confirm and agree that I can read and understand the terms and conditions in English language. I agree to receive all documents/ correspondence in English language.
            </li>
            <li>
                I confirm that I have been informed by the Co-Lenders about the other documents that may be submitted apart from my Aadhaar number for establishing my identity and address proof. However, I have voluntarily chosen to provide my Aadhaar number.
            </li>
            <li>
                I hereby declare that my acceptance of these Disbursement Terms is not in and will not result into any contravention of any applicable laws including any notifications/directions issued by any governmental or statutory authority from time to time.
            </li>
            <li>
                I represent that the information and details provided by me and the documents submitted by me are true, correct and that I have not concealed any information from the Co-Lenders and I undertake to inform the Co-Lenders of any changes therein, immediately and I have not suppressed any information that might affect the Co-Lenders' decision in sanctioning/ granting me the Loan(s). In case any of the information submitted by me is found to be false or untrue or misleading or misrepresenting, I am aware that I may be held liable for it.
            </li>
            <li>
                I have read and understood the fees and charges as may be applicable to the Loan that I may avail from time to time.
            </li>
            <li>
                I confirm that no insolvency/bankruptcy proceedings or suits for recovery of outstanding dues have been initiated and / or are pending against me.
            </li>
            <li>
                I hereby authorize the Co-Lenders to exchange or share information, documents and details relating to my Loan to their group companies or any third party, as may be required or deemed fit, during and after disbursal of the Loan and/or related offerings or other products / services that I may apply for to Co-Lenders from time to time.
            </li>
            <li>
                I hereby consent to and authorize the Co-Lenders to increase or decrease the Loan assigned to me on the basis of any Co-Lender's internal credit policy before disbursing the Loan, such revised limits being duly intimated to me.
            </li>
            <li>
                I understand and acknowledge that the Co-Lenders have the absolute discretion, without assigning any reasons to refuse the disbursal of my Loan despite issuing the sanction letter and that Co-Lenders are not liable to provide me a reason for the same.
            </li>
            <li>
                I understand and acknowledge that the Co-Lenders shall have the right to make disclosure of any information including my Aadhar relating to me including personal information (including sensitive personal information), details in relation to Loan, defaults, security, etc. to the TransUnion CIBIL Limited (CIBIL) and/or any other credit information company and/or any other governmental/regulatory/statutory or private agency / entity, credit bureau, the Reserve Bank of India ("RBI"), Central KYC Registry, including publishing the name as part of wilful defaulter's list from time to time, as also use for KYC information verification, credit risk analysis, or for other related purposes. I acknowledge and agree that each of such party may use my information including but limited to sensitive personal information as per their discretion.
            </li>
            <li>
                I agree and accept that either of or both the Co-Lenders may in its/their sole discretion, by itself/ themselves or through authorised persons, advocate, agencies, bureau, etc. verify any information given, check credit references, employment details and obtain credit reports to determine creditworthiness from time to time.
            </li>
            <li>
                I acknowledge and understand that acting under my due authorisation, the Co-Lenders have performed my credit checks on my behalf and have obtained my credit report while issuing the sanction letter for the purpose of assessing my credit worthiness through a credit information company or otherwise.
            </li>
            <li>
                I have not taken any loan from any other bank/ finance company unless specifically declared by me.
            </li>
            <li>
                I represent and agree that the funds shall be used for the Purpose specified above and will not be used for any illegal, speculative or antisocial purpose or for any purpose prohibited under applicable law or RBI regulations
            </li>
            <li>
                I hereby confirm to PayU Finance India Private Limited and KrazyBee Services Private Limited that my annual household income is more than INR 3,00,000/- (Rupees Three Lakh), that is, on an average more than INR 25,000/- (Rupees Twenty-Five Thousand) per month. For purpose of this declaration, I have considered income of myself, my spouse and our unmarried children.
            </li>
            <li>
                I have clearly understood and accepted the charges, including any and all applicable taxes, listed above.
            </li>
            <li>
                I hereby confirm that I contacted the Co-Lenders for my own personal requirement of personal loan and no representative of the Co-Lenders has emphasized or induced me directly / indirectly to apply for the Loan.
            </li>
            <li>
                I consent that the reference contacts provided by me may be contacted for verification of my identity, repayment capability and/or to make collection efforts in case of breach of the Disbursement Terms by me including failure to make the repayments on the Due Date.
            </li>
            <li>
                I understand and accept that any moratorium or deferment of EMI/FMI that is provided by the Co-Lenders on the Loan under this Loan Summary shall be at their sole discretion and there shall be no demur or protest by me in this regard.
            </li>
            <li>
                I am, neither directly nor indirectly, related to the Co-Lenders' director/s as contemplated under the provisions of Companies Act, 2013 and I am not a politically exposed person as per the applicable KYC guidelines of RBI.
            </li>
            <li>
                I hereby give my explicit consent that the Platform and the Co-Lenders are authorized to obtain my Credit Information Report (CIR) from the Credit Information Companies and the charges of buying the CIR will be deducted from the loan disbursed/sanctioned amount, if the option of buying the CIR is availed during the application of the Loan.
            </li>
        </ol>
        <p class="fw">
            I HEREBY IRREVOCABLY AND UNCONDITIONALLY CONFIRM THAT I HAVE READ AND UNDERSTOOD THE STANDARD TERMS AND CONDITIONS APPLICABLE TO THIS LOAN AS APPROVED BY THE CO-LENDERS AND I ACCEPT THIS LOAN SUMMARY AFTER HAVING READ, ANALYSED, UNDERSTOOD AND ACCEPTED EACH TERM OF THE LOAN SUMMARY AND THE STANDARD TERMS AND CONDITIONS FOR DISBURSAL OF THE LOAN.
        </p>
    </div>
</div>
<!--Third Div Completed-->

<!--Fourth Div-->
<div class="div-4">
    <h4>STANDARD TERMS AND CONDITIONS</h4>
    <p>
        The disbursal and repayment of the Loan will at all times be governed by these standard terms and conditions ("Standard Terms") read together with the Loan Summary(ies) and other Transaction Documents, as amended and agreed between the Co-Lenders and the Borrower from time to time.
    </p>

    <ol type="1">

        <!--1-->
        <li class="fw">Definitions:</li>
        <p class="MarginClass">
            In these Standard Terms unless there is anything repugnant to the subject or context thereof, the expressions listed below, if applicable, shall have the following meanings:
        </p>
        <ol type="i" class="MarginClass">
            <li>
                "Access Code(s)" means any authentication mode as approved, specified by the Co-Lenders including without limitation combination of user name and password.
            </li>
            <li>
                "Account" means the bank account of the Borrower where the Loan disbursement is requested by the Borrower and more specifically provided under the Customer Information section of this document.
            </li>
            <li>
                "Business Day" means a day (other than a Saturday or a Sunday or a public holiday) on which Co-Lenders and/or the banks are open for general business in Bangalore Gurugram, Mumbai and New Delhi.
            </li>
            <li>
                "Co-Lenders" means the lenders, details of which are provided in the Loan Summary.
            </li>
            <li>
                "Due Date" means the date on which an Instalment of the principal amount of the Loan, interest and /or any other amount payable under the Transaction Documents and/or balance of the Loan amount, as the case may be, is due for payment under the terms of the Transaction Documents (or otherwise).
            </li>
            <li>
                "Increased Costs" means
                <ol type="a">
                    <li>
                        a reduction in the rate of return from the Loan(s) or on the Co-Lenders' overall capital (including as a result of any reduction in the rate of return on capital brought about by more capital being required to be allocated by the Co-Lenders)
                    </li>
                    <li>
                        any additional or increased cost including provisioning as may be required under or as may be set out in RBI regulations or any other such regulations from time to time; or
                    </li>
                    <li>
                        a reduction of any amount due and payable under the Transaction documents.
                    </li>
                </ol>
            </li>
            <li>
                "Instalment" means the amount of monthly payment specified in the Transaction documents necessary to amortize the Loan with interest over the period of the Loan.
            </li>
            <li>
                "Interest" means the interest payable by the Borrower to the Co-Lenders on the Outstanding Balance in accordance with this Disbursement Terms.
            </li>
            <li>
                "Loan" means the loan amount applied for by the Borrower and duly sanctioned by the Co-Lenders as per the Disbursement Terms.
            </li>
            <li>
                "Loan Summary" means Summary of Loan Terms specified above and furnished to the Borrower or any other persons from time to time in connection with the Loan.
            </li>
            <li>
                "MITCs" means most important terms & conditions of the Disbursement Terms annexed as "Annexure A" to this Disbursement Terms;
            </li>
            <li>
                "Non-Performing Asset (NPA)" means in case of interest payments in respect of term loans, an account will be classified as NPA if the interest applied at specified rests remains overdue for more than 90 days.
            </li>
            <li>
                "Prepayment Charges" means the amount equivalent to the difference between New Outstanding Balance and the Existing Outstanding Balance that shall be paid as prepayment charges by the Borrower in case of prepayment of any instalment/ part prepayment of the Loan. For the purpose of this definition:
                <br/> "New Outstanding Balance" means the Outstanding Balance remaining due under the Loan pursuant to and post prepayment of any instalment under the Loan; and<br/> "Existing Outstanding Balance" means the Outstanding Balance which was remaining due to be paid under the Loan prior to prepayment of the relevant instalment under the Loan, as reflected under the repayment schedule provided by the Co-Lenders; and<br/> "Outstanding Balance" means collectively the principal, interest, compound interest, default charges/additional interest, any other charges, dues and monies payable, costs and expenses, reimbursable, as outstanding from time to time and whether any of them are due or not in relation to the Loan.
            </li>
            <li>
                Repayment" means the repayment of the principal amount of Loan together with interest thereon by way of Instalments including default charges/ additional interest or otherwise, commitment and/or any other charges, fees or other dues payable in terms of the Transaction Documents to the Co-Lenders.
            </li>
            <li>
                "Repayment Schedule" means the Scheduled process of the repayment of the loan containing the details of the exact due dates for repayment of the loan, frequency of repayment, breakup between principal and interest, any other charges, fees or other dues payable in terms of the Transaction Documents to the Lender enclosed as "Annexure B".
            </li>
            <li>
                "Sanctioning Authority" means any agency or person which is duly appointed, empowered or authorized to enact, administer, implement and/or enforce sanctions, including (without limitation): United Nations Security Council
            </li>
            <li>
                "Special Mention Account (SMA)" means an account which is exhibiting signs of incipient stress resulting in the borrower defaulting in timely servicing of her debt obligations, though the account has not yet been classified as NPA.
            </li>
            <li>
                "Tenure" shall be the time period of the Loan as specified in the Transaction Documents.
            </li>
            <li>
                "Transaction Documents" shall include the sanction letter issued to the Borrower in relation to this Loan, Loan Summary, Disbursement Terms and Standard Terms and other such documents designated by Co-Lenders as Transaction Documents.
            </li>
        </ol>
        <!--2-->
        <li class="fw">Interpretation</li>
        <p class="MarginClass">
            Capitalized terms used in these Standard Terms but not defined herein, shall have the meaning ascribed to such terms under the Loan Summary.
        </p>
        <!--3-->
        <li class="fw">Sanction and Disbursement</li>
        <ol type="i" class="MarginClass">
            <li>The Co-Lenders have agreed to grant the Loan to the Borrower on the basis of the information and representations provided in the Loan Summary and other Transaction Documents. Grant of the Loan and acceptance of the Borrower's request shall be at the absolute discretion of the Co-Lenders and the Co-Lenders shall not be required to notify any rejection of the final disbursement of the Loan to the Borrower, whether before or after issuing the sanction letter.</li>
            <li>The Borrower may request for disbursement only if: (a) no Event of Default or potential event of default has occurred or is continuing, (b) no material adverse event in the opinion of the Co-Lenders has occurred and (c) the Borrower has agreed to the terms of the Transaction Documents.</li>
            <li>The Borrower's request after grant of the sanction letter for the Loan is irrevocable, unless rejected by the Co-Lenders.</li>
            <li>Subject to satisfaction of all the conditions precedents, the Co-Lenders shall disburse Loans into the Account and the Borrower confirms that the Loan shall be utilized only for the Purpose and subject to the terms under the Transaction Documents. Any such disbursement made by the Co-Lenders into the Account (whether in the name of the Borrower or any third party) shall be a co-originated Loan granted by both the Co-Lenders.</li>

        </ol>
        <!--4-->
        <li class="fw">Interest and other charges</li>
        <ol type="i" class="MarginClass">
            <li>The Loan(s) shall carry interest at the rate specified in the Loan Summary and the Transaction Documents.</li>
            <li>In case of an Event of Default, Borrower will, to the extent permitted by law, be required to pay interest (before as well as after judgment / award) and such other charges plus GST (as applicable) mentioned in this Loan Summary and/or any other Transaction Documents on the overdue amount to the Co-Lenders on demand, for the period from (and including) the original Due Date for payment to (but excluding) the date of actual payment along with the default charges.</li>
            <li>The Borrower acknowledges and agrees that (i) the rates of interest specified in the Transaction Documents are reasonable and that they represent genuine pre-estimates of the loss expected to be incurred by the Co-Lenders in the event of non-payment of any monies by the Borrower; and (ii) the rate of interest payable by the Borrower shall be subject to change prospectively based on the monetary policies as may be changed by the RBI and other factors impacting the interest rates and such changes shall be duly communicated to the Borrower by the Co-Lenders either jointly or severally.</li>
            <li>In case the Borrower wishes to prepay the Loan before the Due Date, such prepayment will be subject to Prepayment Charges as mentioned in the Loan Summary, as applicable to such prepayment. It is clarified that the Rate of Interest shall be charged for the full Tenure of the Loan including unexpired Tenure under each Loan.</li>
        </ol>
        <!--5-->
        <li class="fw">Payments:</li>
        <ol type="i" class="MarginClass">
            <li>The Borrower shall make payment of each Instalment or any other payment under the Transaction Documents on or before the respective Due Date. No Due Date shall exceed the Tenure of the Loan.
            </li>
            <li> If the respective Due Date is not a Business Day, then the Borrower agrees that the payment shall be made on the preceding Business Day.</li>
            <li>All payments shall be made in freely transferable funds without any set off, counter claim or any deduction. The Borrower shall not deduct or withhold any tax at source from the payment to be made to the Co-Lenders.</li>
            <li>Notwithstanding anything to the contrary, the Co-Lenders may, at any time, without assigning any reason, cancel the undisbursed portion of the Loan, if any, and can also recall any or all portion of the disbursed Loan on demand in the event of occurrence of an Event of Default. Upon such recall, the Loan and other amounts stipulated by the Co-Lenders shall be payable forthwith.</li>
            <li>The Borrower shall make repayment of the principal amount under the Loan(s) in such proportion and periodicity as may be provided in the Transaction Documents or as communicated by the Co-Lenders from time to time.</li>
            <li>The Borrower may, subject to payment of Prepayment Charges, prepay the outstanding principal amounts of Loan in full before the Due Date.</li>
            <li class="fw">If the Borrower fails to pay any amount payable on the Due Date, the Borrower shall be liable to pay Platform Late Payment Charges along with other default charges on the overdue amount from the Due Date up to the date of repayment of all the amounts of the Loan mentioned herein. Any applicable interest accruing under this Clause shall be included in the existing overdue EMI/FMI and shall be due and payable along with the EMI/FMI amount.</li>
        </ol>
        <!--6-->
        <li class="fw">Representations and Warranties:</li>
        <ol type="i" class="MarginClass">
            <li>
                The Borrower makes the representations and warranties set out in this Section 6.1 to the Co-Lenders:
            </li>
            <ol type="a" class="MarginClass">
                <li> The Borrower has the competence and has obtained all authorizations (which is in full force and effect) to enter into and perform his/her obligations under the Transaction Documents;</li>
                <li>The Loan once granted by the Co-Lenders under Transaction Documents constitutes legal, valid and binding obligations of the Borrower enforceable in accordance with their respective terms;
                </li>
                <li>The Borrower is in compliance with all laws (including laws relating to environment, social and labour, anti-corruption and anti-money laundering) applicable to him / her;</li>
                <li>The entry into, delivery and performance by the Borrower of, and the transactions contemplated by the Transaction Documents, do not and will not conflict: (a) with any law; (b) with any document which is binding upon the Borrower or on any of its assets;</li>
                <li>The Borrower has a valid agreement, engagement or arrangement with the Portal / Platform which is currently subsisting, and the Portal / Platform has not blacklisted, delisted, suspended or otherwise terminated the agreement, engagement or arrangement with the Borrower;</li>
                <li>Except to the extent disclosed to the Co-Lenders, no litigation, arbitration, administrative or other proceedings are pending or threatened against the Borrower or its assets, which, if adversely determined, might have a material adverse effect;</li>
                <li> All information communicated to or supplied by or on behalf of the Borrower to the Co-Lenders, whether through the Platform or directly, from time to time, are true and fair/ true, correct and complete in all respects as on the date on which it was communicated or supplied; and (b) Nothing has occurred since the date of communication or supply of any information to the Co-Lenders which renders such information untrue or misleading in any respect;</li>
                <li>The Borrower is not a specially designated national or otherwise sanctioned, under sanctions (and related laws) promulgated by any Sanctioning Authority; and</li>
                <li>The Borrower has not taken any action and no other steps have been taken or legal proceedings started by or against it in any court of law/ other authorities for its insolvency, bankruptcy, winding up, dissolution, administration or re- organization or for the appointment of a receiver, administrator, administrative receiver, trustee or similar officer of the Borrower or of any or all if the assets of the Borrower.</li>
                <li>The Borrower is not a politically exposed person (PEP). PEP are individuals who are or have been entrusted with prominent public functions in a foreign country.</li>

            </ol>
            <li>Each of the representations set out in Section 6.1 shall be deemed to be repeated on each day during the Tenure of the Loan.</li>
        </ol>
        <!--7-->
        <li class="fw">Covenants:</li>
        <ol type="i" class="MarginClass">
            <li>The Borrower shall provide all payment mandates including but not limited to electronic clearing service (ECS) or national automated clearing house (NACH) mandate, as and when demanded by the Co-Lenders, to the Co-Lenders or to any person nominated by the Co-Lenders.</li>
            <li>Borrower shall ensure that all payment mandates including ECS and NACH mandate, if any, provided to the Co-Lenders or to any person nominated by the Co-Lenders, are honoured at all times and such mandates are not altered or amended without prior permission of the Co-Lenders.</li>
            <li>The Borrower shall comply with all laws applicable (including any anti-money laundering laws and anti-terrorism financing laws).respect to the end use of the Loan.</li>
            <li>The Borrower shall ensure that the obligations under the Transaction Documents shall at least rank pari passu with all its unsecured and unsubordinated obligations.</li>
            <li>The Borrower shall, within 3 (three) Business Days of demand by the Co-Lenders, pay the amount of any Increased Costs incurred by the Co-Lenders as a result of: (i) the introduction of or any change in (or in the interpretation, administration or application of any law or regulation; (ii) compliance with any law or regulation made before or after the date of relevant Loan (including any law or regulation concerning capital adequacy, prudential norms, liquidity, reserve assets or tax) or (ii) on account of factors beyond the control of the Co-Lenders.</li>
            <li>The Borrower irrevocably and unconditionally agrees that the Borrower shall indemnify and hold harmless the Co-Lenders, severally and jointly, to the fullest extent permitted under applicable law, for all or any losses and liabilities (including due to claims by a third party), incurred by the Co-Lenders as a result of acts or omissions of the Borrower or any breach of any Transaction Documents by the Borrower.</li>
            <li>The Borrower shall submit the details of financials, sales details, stock and book debts statement on such periodicity as may be required by the Co-Lenders.</li>
            <li>The Borrower shall promptly but not later than 5 days provide upon request of the Co-Lenders any further document/information as maybe required by the Co-Lenders.</li>
            <li>The Borrower undertakes to ensure that all information provided to the Co-Lenders shall remain true, valid and correct at all times during the Tenure of the Loan.</li>
            <li>The Borrower irrevocably and unconditionally agrees to indemnify the Co-Lenders for the misuse of funds/product/services availed from the Co-Lenders. The Borrower shall use the funds for the legitimate Purpose only, as specified in the Loan Summary.</li>
            <li>The Borrower shall not:</li>
            <ol type="a" class="MarginClass">
                <li>use the fund for purchase of gold in any form, (including primary gold, gold bullion, gold jewellery, gold coins, units of gold exchange traded funds (ETF) and units of gold mutual funds);</li>
                <li>directly or indirectly: (a) use the Loan in any transaction with or for the purpose of financing the activities of, any person/country currently subject to any sanctions by Sanctioning Authority; and (b) take part in or financing any activity, production, use of, trade in, distribution of, or otherwise involved in any exclusion list; and</li>
                <li>directly or indirectly, make or offer any payment, gift or other advantage which is intended to, or does, influence or reward any person (whether or not they are in the public sector) for acting in breach of an expectation of good faith, impartiality or trust or otherwise performing their function improperly.</li>
                <li>.use the funds to invest in any real estate activities, capital market, equity market, and to repay any personal loan/ housing loan/ rupee loan or use of the funds for working capital or general corporate purposes.</li>
            </ol>

            <li>The Borrower shall provide end use certificate in a form and manner satisfactory to the Co-Lenders, if and as requested by the Co-Lenders.</li>
            <li>The Borrower shall from time to time, if required by the Co-Lenders, provide security, in a form and manner satisfactory to the Co-Lenders.</li>
            <li>The Borrower shall promptly notify the Co-Lenders in writing upon occurrence of any breach of any representations, warranties, covenants, undertakings or any other terms of these Standard Terms or any other Transaction Document, or occurrence of any Event of Default, together with the steps taken to remedy it. Upon the breach being reported, the Co-Lenders may, without prejudice to any of its rights under law or contract, in their sole discretion recommend implementation of corrective measures to remedy such breach in a form, manner and time as may be necessary or desirable to the Co-Lenders.
            </li>
            <li>The Borrower shall ensure that throughout the Tenure of the Loan a valid agreement, engagement or arrangement with the Portal/ Platform shall subsist and the Portal / Platform has not blacklisted/delisted/suspended or otherwise terminated such arrangement. This shall be considered an event of default for the purposes of the Loan.</li>
            <li>Notwithstanding any of the provisions of the Indian Contract Act, 1872 or any other applicable law or anything contained in the Transaction Documents, the amounts repaid by the Borrower shall be appropriated first towards cost, charges and expenses and other monies; secondly towards interest on cost charges and expenses and other monies; thirdly towards interest on the delayed payments; fourthly towards interest payable under the Transaction Documents and lastly towards repayment of any principal amounts.</li>
            <li>The Borrower is aware that transmission of these terms and conditions, instructions, acceptances and communications ("Communications") through electronic means such as email, SMS text messaging, websites, online acceptance, etc. ("Electronic Media") involves a number of risks including fraudulent alterations and incorrect transmissions and absence of confidentiality. However, the Borrower is desirous of receiving Communications from and providing Communications to the Co-Lenders through the Electronic Media for various matters under these Disbursement Terms including in relation to the Loan and the operation thereof, and agrees, confirms and undertakes that the Borrower shall be solely responsible and liable for any incorrect or improper Communications or losses arising from such Communications.
            </li>

        </ol>
        <!--8-->
        <li class="fw">Events of Default:</li>
        <ol type="i" class="MarginClass">
            <li>The Borrower shall be deemed to have committed default on the occurrence of, inter-alia but not limited to, any one or more of the following events (hereinafter referred to as "Event of Default"):
            </li>
            <ol type="a" class="MarginClass">
                <li>Default has occurred in the repayment/ payment of any monies in respect of the Loan (whether at stated Due Date, by acceleration or otherwise) under the terms of the Transaction Documents.
                </li>
                <li>Default (other than a payment default) has occurred in the performance of any covenant, representation, warranty, condition, agreement or obligation on the part of the Borrower under the Transaction Documents and such default has continued for a period of 10 (ten) days after notice in writing thereof has been given to the Borrower or as the case may be, to such other person, by the Co-Lenders (except where the Co-Lenders are of the opinion that such default is incapable of remedy, in which event, no notice shall be required).</li>
                <li>The Borrower has, or there is a reasonable apprehension that the Borrower would, voluntarily or involuntarily become the subject of proceedings under any bankruptcy or insolvency law, or is voluntarily or involuntarily dissolved, or declared insolvent, or if an attachment or distrait has been levied on the Borrower's assets or any part thereof or certificate proceedings have been taken or commenced for recovery of any dues from the Borrower or if one or more judgments or decrees have been rendered or entered against the Borrower and such judgments or decrees are not vacated, discharged or stayed for a period of 30(thirty) days, and such judgments or decrees involve in the aggregate, a liability which could have a material adverse effect.
                </li>
                <li>Death of the Borrower, lunacy or any other circumstances leading to the Borrower becoming legally incapacitated to discharge his/her obligations herein,</li>
                <li>Breach of any representation, warranty, declaration or confirmation made or deemed to be made under the Transaction Documents including providing of incorrect information and/or documents.
                </li>
                <li>The Borrower is unable or has admitted in writing its inability to pay any of its indebtedness as and when they mature or become due</li>
                <li>The security, if any, for the Loan is in jeopardy or ceases to have effect in the sole opinion of the Co-Lenders.</li>
                <li> It is or becomes unlawful for the Borrower to perform any of his/her obligations under the Transaction Documents.</li>
                <li>The Borrower is in breach of any other loan/facility/any agreement with any other person/ entity/ lender.</li>
                <li>The status of the Borrower changes from resident Indian to non-resident Indian.</li>
                <li>The Borrower is charged or convicted by any Court of law or Government / regulatory / supervisory authorities for any penal/ criminal offence or offence of a moral turpitude.</li>
            </ol>
            <li>An event of default howsoever described (or any event which with the giving of notice, lapse of time, determination of materiality or fulfilment of any other applicable condition or any combination of the foregoing would constitute an event of default) occurs under any agreement or any indebtedness of the Borrower or becomes capable, at such time, of being declared due and payable under such agreements before it would otherwise have been due and payable.</li>
            <li> One or more events, conditions or circumstances (including any change in law) shall occur or exist which could have a material adverse effect.</li>
            <li>The Borrower shall promptly notify the Co-Lenders in writing upon becoming aware of any default and the steps, if any, being taken to remedy it.</li>
        </ol>
        <!--9-->
        <li class="fw">Consequences of Event of Default:</li>
        <ol type="i" class="MarginClass">
            <li>[Upon occurrence of any Event of Default, each of the Co-Lenders shall be jointly and/ or severally entitled at its absolute discretion to inter alia:</li>
            <ol type="a" class="MarginClass">
                <li> Call upon the Borrower to pay forthwith the outstanding balance of the Loan together with interest and all sums payable by the Borrower to the Co-Lenders;</li>
                <li>Call upon the Borrower to pay all claims, costs, losses and expenses that may be incurred by the Co-Lenders because of any act or default on the part of the Borrower with respect to the Loan and/or for the recovery of the outstanding dues (including legal/attorney fee) and/or on account of failure of the Borrower of any of the terms and conditions under the Transaction Documents;</li>
                <li>Enforce any rights available to it under any law or contract.]</li>
            </ol>
        </ol>
        <!--10-->
        <li class="fw">Confidentiality:</li>
        <p class="MarginClass">The Borrower undertakes to keep all the terms and conditions disclosed in the Disbursement Terms, Transaction Documents and other correspondence exchanged with the Co-Lenders as a part of the Loan as confidential and agrees not to disclose it to any third party without taking a prior written consent from the Co-Lenders. However, the Co-Lenders shall have the right to disclose the details of the Borrower to the authorities and Governmental bodies and other bureaus (including credit bureaus) in order to comply with all the applicable laws and to any outsourced service providers and other third parties for the purpose of enforcing any of their rights under these Disbursement Terms, Transaction Documents and other correspondence exchanged with the Co-Lenders, provided such disclosure is in compliance with applicable laws, including the guidelines laid down by the RBI and any acts enacted for the protection of disclosure of personal data.</p>
        <!--11-->
        <li class="fw">Miscellaneous:</li>
        <ol type="i" class="MarginClass">
            <!--11-1-->
            <li class="fw">Online Transactions:</li>
            <ol type="a" class="MarginClass">
                <li>For ease of operation of the Borrower, Borrower shall have the option of applying for further facilities provided by the Co-Lenders using online secure platforms as may be specified by the Co-Lenders (hereinafter referred to as "Online Loan").The Online Loan shall be extended to the Borrower at the sole discretion of the Co-Lenders subject to the Borrower complying with the Co-Lenders' credit parameters and submitting all documents/information as may be required by Co-Lenders in such form as may be specified by the Co-Lenders from time to time.</li>
                <li>It shall be the sole responsibility of the Borrower to ensure that the Access Code in relation to any account of the Borrower opened whether with Co-Lenders platform or the Portal is not compromised or shared with any other individual / third party.</li>
                <li>The Borrower expressly agrees and acknowledges to have read and understood the terms applicable for usage of the Online Loan and be bound by such terms and conditions (as amended by the Co-Lenders from time to time) at all times during the tenure of such Online Loan.</li>
                <li>The Co-Lenders shall have no obligation to verify the authenticity of any transaction/instruction received or purported to have been received from the Borrower through the Online Loan or purporting to have been sent by the Borrower other than by means of verification of the Access Codes.</li>
                <li>All the records of the Co-Lenders with respect to the online request for Loan arising out of the use of the Online Loan shall be conclusive proof of the genuineness and accuracy of the transaction. While the Co-Lenders shall endeavour to carry out the instructions promptly, they shall not be responsible for any delay in carrying on the instructions due to any reason whatsoever, including due to failure of operational systems or any requirement of law.</li>
                <li>Borrower can check the availability of a pre-approved offer that may be made by the Co-Lenders through Online Loan. Any pre-approved offer by the Co-Lenders does not constitute grant of loan/ Loan(s) to the Borrower and shall be subject to the terms as may be specified by Co-Lenders from time to time.</li>
                <li>.Borrower acknowledges and accepts that the Co-Lenders may permit/allow anybody quoting the correct Access Codes and other details to conduct the type of operations which are permitted under the Online Loan.</li>
            </ol>
            <!--11-2-->
            <li class="fw">Notices</li>
            <ol type="a" class="MarginClass">
                <li>Any notice or request to be given or made by a party to the other shall be in writing. Such notice or request shall be deemed to have been duly received by the party to whom it is addressed if it is given or made at the address specified below or at such other address as may be agreed from time to time.</li>
                <li>Any notice pursuant hereto shall be deemed to be duly given and served if sent by post/ courier/ telegram/ facsimile transmission/ e-mail addressed to the Borrower's address/es mentioned hereinabove or in such other electronic mode duly notifying the Borrower and such notice other than by way of e-mail/ other electronic modes shall be deemed to take effect on the second working day following the date of the posting or the actual date of receipt, whichever is earlier. If the notice is sent through e-mail or any other electronic mode, the notice shall be deemed to be served when the relevant receipt of such notice being read is given, or where no read receipt is requested by the Co-Lenders, at the time of sending.
                </li>
                <li class="fw ">
                    For the Co-Lenders:
                </li>
                <p>
                    Registered office or corporate office address as specified in the Disbursement Terms.
                </p>
                <li class="fw ">
                    For the Borrower:
                </li>
                <p>
                    The correspondence address as stated in the Customer Information section of this document. However, in the event the Borrower is not reachable at his/her correspondence address, all correspondence and interaction will be undertaken at the permanent address provided by the Borrower. The Co-Lenders may also agree to act on the basis of request made via registered email ID of the Borrower. Provided however that a notice or communication to any Borrower shall be deemed to be a notice or communication to other Borrower.
                </p>
            </ol>
            <!--11-3-->
            <li>In the event of any disputes, differences, claims and questions whatsoever between the parties hereto arising out of or in connection with or incidental to or touching the Transaction Documents or the construction or application thereof or any clauses or thing contained under the Transaction Documents or in respect of any account and the duties, responsibilities and obligations of either party hereunder or as to any act or omission of any party or as to any other matter in any way relating to the Transaction Documents or the rights, duties and liabilities of any party under the Transaction Documents, such dispute shall be referred to and settled by arbitration in accordance with the Arbitration and Conciliation Act, 1996 or any statutory modification or re-enactment thereof for the time being in force, such arbitration being administered either physically through a recognised independent institution or electronically by an independent institution, in accordance with such institution's Dispute Resolution Rules ("Rules").
            </li>
            <!--11-4-->
            <li>The parties agree that the aforesaid proceedings shall be carried out by a sole arbitrator appointed under the Rules. The juridical seat of the arbitration shall be at Bengaluru, India. The language of the arbitration shall be English. The law governing the arbitration proceedings shall be Indian law. Each party shall bear its own cost of arbitration, however the losing party shall reimburse the winning party or parties in respect of the costs incurred by the winning party in respect of the arbitration as may be provided in the arbitration order. The decision of the arbitrator shall be final and binding on the parties. Subject to the above, the competent courts at Bengaluru shall have exclusive jurisdiction .The Co-Lenders shall, without prejudice to any of its specific rights under any other agreements with the Borrower, at its sole discretion, be at liberty to apply any other money, amounts, securities and other property of the Borrower (whether singly or jointly with another or others) in possession of the Co-Lenders or any of its subsidiary/ affiliate/ associate company in or towards payment of the dues under Loan granted under the Transaction Documents. The Borrower can avail Online Loan on the Portal / Platform.
            </li>
            <!--11-5-->
            <li>The Co-Lenders shall be entitled at the sole risk and cost of the Borrower to engage one or more person(s) to collect the Borrower's dues and shall further be entitled to share such information, facts and figures pertaining to the Borrower as the Co-Lenders deem fit. The Co-Lenders shall have the right to disclose or publish any information regarding the Borrower or guarantor(s) (if any) and any information and documents that they might possess from time to time to:</li>
            <ol type="a">
                <li>any of its branches or with other banks, financial institutions, TransUnion CIBIL Limited, credit information companies, CKYCR, RBI, credit reference or rating agencies/bureaus or other individuals/entities either in response to their credit inquiries directed to the Co-Lenders or in the event of the Borrower not complying with any terms and conditions herein or otherwise;</li>
                <li>the Reserve Bank of India and/or any other statutory authority or official of the Government of India or that of any other state.</li>
            </ol>
            <!--11-6-->
            <li>The Borrower shall not assign or transfer all or any of its rights, benefits or obligations under the Transaction Documents. Each Lender may, at any time, assign or transfer all or any of its rights, benefits and obligations under the Transaction Documents without any consent or permission from the Borrower.
            </li>
            <!--11-7-->
            <li>The Borrower acknowledges that the Co-Lenders have or may have business and other transactions with third parties (including those who are in the business of manufacturing, supplying or otherwise dealing with any asset being financed by the proceeds of this Loan) and hereby waives any conflict of interest that it may have on such arrangement. Further, the Borrower acknowledges that any contract or arrangement between the Co-Lenders and such third parties are independent of these Standard Terms.</li>
            <!--11-8-->
            <li>The Co-Lenders reserve the right to amend these Standard Terms (except amendment to rate of Interest) by taking the consent of the Borrower. It is however clarified that the rate of Interest may be varied from time to time at the sole discretion of the Co-Lenders based on, among other things, the behavior and performance of the Borrower. The Co-Lenders may at their sole discretion also change the rate of Interest from time to time, even otherwise. The rate of Interest may also be changed pursuant to directions issued by RBI or other Governmental Authorities. Any such variation or change in the rate of Interest will be applicable prospectively and the Co-Lenders shall intimate the Borrower in relation to the same at least 15 days or such period as may be required by applicable law prior to such change by way of dashboard notification on the Platform or otherwise. The Borrower shall have an option to prepay the facility/ Loan in case of such change at any time prior to such variation or change taking effect. Any repayment thereafter will be subject to the applicable varied/changed rate of Interest.
            </li>
            <!--11-9-->
            <li>The Co-Lenders shall be entitled to set-off all monies, securities, deposits and other assets and properties belonging to the Borrowers and/or the guarantor(s) in the possession of the Co-Lenders, whether in, or on any account of the Co-Lenders or otherwise, whether held singly or jointly by the Borrowers with others and may appropriate the same.</li>
            <!--11-10-->
            <li>GST: All the charges and fees mentioned in this Transaction Documents shall be subject to applicable GST as per applicable GST laws. Any Borrower who is not registered under Goods and Service Tax Act (GST) shall not be eligible to claim input of GST paid on charges levied.
                <p>For the purpose of this clause, the term 'GST' or 'GST law' shall include the Central Goods and Services Tax ('CGST'), the State Goods and Services Tax ('SGST'), Integrated Goods and Services Tax ('IGST'), Union Territory Goods and Services Tax ('UTGST') and any other taxes levied under the GST related legislations in India as may be applicable. The term 'GST legislation/s' should be accordingly interpreted.</p>
            </li>
        </ol>

        <!--12-->
        <li class="fw">Grievance Redressal Mechanism</li>
        <ol type="i" class="MarginClass">
            <li class="fw "> Grievance Redressal Mechanism of the Platform:</li>
            <p class="MarginClass">Borrower can raise their concerns pertaining to the Platform, EMI schedule, Loan Type, Processing Fee and/ or any other charges or any other concern related to the Loan to authorised representatives of Finnovation Tech Solutions Private Limited as below. Please refer to https://www.Northcredits.in/grievance-redressal for the updated Grievance Redressal Policy information.</p>

            <li class="fw "> Grievance Redressal Officer</li>
            <p class="MarginClass">Borrowers are requested to address all their grievances at the first instance to the Grievance Redressal Officer. The contact details of the Grievance Redressal Officer are:
            <div class="MarginClass">
                <p>Ms. Meghana Shah<br> Company: Finnovation Tech Solutions Private Limited<br> Address: 16/3, Adarsh Yelavarthy Centre, opp. to Frank Anthony School<br> Cambridge Layout,Jogupalya Bangalore Karnataka- 560008<br> Contact: 080-44292200<br> Email: help@hcredits.in<br><br> The Grievance Redressal Officer may be reached on the number provided above anytime between 10:00 to 21:00 from Monday to Friday and 10:00 to 19:00 on Saturdays except public holidays or through the e-mail address above. The Grievance Redressal Officer shall endeavour to resolve the grievance within a period of (14) fourteen days from the date of receipt of a grievance.
                </p>
            </div>

            <li class="fw ">Nodal Office</li>
            <p class="MarginClass">If the Borrower does not receive a response from the Grievance Redressal Officer within (14) fourteen of making a representation, or if the Borrower is not satisfied with the response received from the Grievance Redressal Officer, the Borrower may reach the Nodal Officer on the number below anytime between 10:00 to 21:00 from Monday to Friday and 10:00 to 19:00 on Saturdaysexcept public holidays or write to the Nodal Officer at the e-mail address below. The contact details of the Nodal Officer are provided below.<br><br> Mr. Puneet Oberoi<br> Designation: Nodal Officer
                <br> Company: Finnovation Tech Solutions Private Limited<br> Address: 16/3, Adarsh Yelavarthy Centre, opp. to Frank Anthony School<br> Cambridge Layout, Jogupalya Bangalore Karnataka- 560008<br> Contact: 080-44292233<br> Email: grievance@Northcredits.in
            </p>

            <li class="fw ">Grievance Redressal Mechanism of the Co-Lender</li>
            <p class="MarginClass">For all grievances against the Co-Lenders, please refer to Grievance Redressal Policy of Lender 1 at https://www.payufin.in/ and the Grievance Redressal Policy of Lender 2 at https://www.kbnbfc.in/grievance-policy. Further, for your convenience, details of the Grievance redressal mechanism of the both the Co-Lenders are provided hereinbelow,</p>
            <div class="MarginClass">
                <p class="fw">Lender 1</p>
                <p class="fw">Grievance Redressal Officer</p>
                <p>Borrowers are requested to address all their grievances at the first instance to the Grievance Redressal Officer. The contact details of the Grievance Redressal Officer are mentioned on https://www.payufin.in/</p>
                <p class="fw">Lender 2</p>
                <p class="fw">Grievance Redressal Officer</p>
                <p>Borrowers are requested to address all their grievances at the first instance to the Grievance Redressal Officer. The contact details of the Grievance Redressal Officer are:<br> Mr. Sauraw Kumar<br> Address: 3rd Floor, No. 128/9, Maruthi Sapphire, HAL Airport Road<br> Murgesh Palya, Bangalore, Karnataka -560017<br> Contact: 080-44292555<br> Email: reachus@kbnbfc.in<br><br> The Grievance Redressal Officer may be reached on the number provided above anytime between 10:00 to 21:00 from Monday to Friday and 10:00 to 19:00 on Saturdays except public holidays or through the e-mail address above. The Grievance Redressal Officer shall endeavour to resolve the grievance within a period of (14) fourteen days from the date of receipt of a grievance.
                </p>
            </div>

            <li class="fw">Nodal Officer</li>
            <div class="MarginClass">If the Borrower does not receive a response from the Grievance Redressal Officer within (14) fourteen of making a representation, or if the Borrower is not satisfied with the response received from the Grievance Redressal Officer, the Borrower may reach the Nodal Officer on the number below anytime between 10:00 to 21:00 from Monday to Friday and 10:00 to 19:00 on Saturdays except public holidays or write to the Nodal Officer at the e-mail address below. The contact details of the Nodal Officer are provided below.
                <p class="fw">Lender 1</p>
                <p>Name and contact details of the Nodal officer is mentioned on https://www.payufin.in/</p>
                <p class="fw">Lender 2</p>
                <p class="fw">Mr. Ajeet Kumar<br> Designation: Chief Operating Officer<br> Address: 3rd Floor, No. 128/9, Maruthi Sapphire, HAL Airport Road<br> Murgesh Palya, Bangalore, Karnataka -560017<br> Contact: 080-44292244<br> Email: grievance@kbnbfc.in
                </p>
            </div>

            <li class="fw">Complaints to Ombudsman</li>
            <p class="MarginClass">In case the Borrower does not receive a response from the Grievance Redressal Official or the Nodal Officer within 1 (one) month from the date of making a representation to the Co-Lenders, or if the Borrower is not satisfied with the response so received, a complaint may be made in accordance with the 'Reserve Bank-Integrated Ombudsman Scheme, 2021 ('Ombudsman Scheme') to the Ombudsman in whose jurisdiction the office of the Co-Lenders complained against, is located. For contact details of the Ombudsman and for salient features of the Ombudsman Scheme, Lender-1 - please refer to website https://www.payufin.in/ and Lender-2 available on our website
                <https:
                //lazypay.in/fair-practice-code.> and https://www.kbnbfc.in/fair-practice-code respectively. A copy of the Ombudsman Scheme is available on the website of the Reserve Bank of India at www.rbi.org.in and also with the Nodal Officers of the Colenders.
            </p>
        </ol>
    </ol>
</div>
<!--Fourth Div Completed-->

<!--Fifth Div-->
<div>
    <h4>ANNEXURE A TO THE DISBURSEMENT TERMS <br>MITC</h4>
    <ol type="1">
        <li>
            We refer to the Disbursement Terms for grant of the Loan.
        </li>
        <li>Capitalized terms used but not defined hereunder shall have the meaning ascribed to the term in other Transaction Documents.</li>
        <li>The Borrower acknowledges and confirms that the below mentioned are the most important terms and conditions in the Disbursement Terms for the Loan (and which would apply to the Borrower in respect of the Loan, upon disbursal of the Loan by the Co-Lenders) and they shall be read in conjunction with the Loan Summary(s), and the Standard Terms:</li>
        <div class="MarginClass" style="margin-top: 10px; margin-bottom: 10px;">
            <table>
                <tr>
                    <th>Borrower</th>
                    <td>AMITA KUMARI</td>
                </tr>
                <tr>
                    <th>Loan Type</th>
                    <td>Term Loan</td>
                </tr>
                <tr>
                    <th>Max Amount Sanctioned (INR)</th>
                    <td>Max Credit Line 3000/-</td>
                </tr>
                <tr>
                    <th>Purpose</th>
                    <td>Household expenses</td>
                </tr>
                <tr>
                    <th>Tenure</th>
                    <td>2 monthly</td>
                </tr>
                <tr>
                    <th>Annualised Fixed Rate of Interest (% per annum)</th>
                    <td>29.95 at fixed rate of interest</td>
                </tr>
                <tr>
                    <th>EMI/FMI Schedule</th>
                    <td></td>
                </tr>
                <tr>
                    <th>Platform late payment /Default Charges (INR)</th>
                    <td>Penalty charges applicable on repayment post Due Date for each instalment:<br> /Default Charges (INR) First Overdue Day penalty charges 2 % of principal overdue*<br> Penalty charges for 2-30 days (on a per day basis) 0.2 % of principal overdue*<br> Penalty charges for 31-90 days (on a per day basis) 0.12 % of principal overdue*<br> *round to nearest rupee
                    </td>
                </tr>
                <tr>
                    <th>Repayment</th>
                    <td>EMI/FMI</td>
                </tr>
                <tr>
                    <th>Risk Category</th>
                    <td>Low</td>
                </tr>
            </table>
        </div>
        <li>The Borrower understands that the Co-Lenders have adopted risk-based pricing, which is arrived at by taking into account, broad parameters like the customers financial and credit profile. Further, the Borrower acknowledges and confirms that the Co-Lenders shall have the discretion to change prospectively the rate of interest and other charges applicable to the Loan without the consent of the Borrower.</li>
        <li>The Borrower acknowledges and confirms having received a copy of each Transaction Document and agrees that this I Annexure is a Transaction Document.</li>
    </ol>
</div>
<!--Fifth Div Completed-->

<!--Sixth Div-->
<div>
    <table style="width:100%">
        <tr>
            <td>S.No.</td>
            <td>Principal (INR)</td>
            <td>Interest (INR)</td>
            <td>Fees (INR)</td>
            <td>Due Date</td>
            <td>Repayable (INR)</td>
        </tr>
        <tr>
            <td>1</td>
            <td>2400</td>
            <td>82</td>
            <td>0</td>
            <td>17 Jul 2022</td>
            <td>2482</td>
        </tr>
        <tr>
            <td>2</td>
            <td>600</td>
            <td>15</td>
            <td>0</td>
            <td>17 Aug 2022</td>
            <td>615</td>
        </tr>
    </table>
    <p class="fw">(Note: The Due Date, interest and repayable amount is subject to change as per the disbursement date of the loan amount.)</p>
    <p>The Lender shall be classifying and/or reporting the Borrower's loan account as a stressed loan account in accordance with applicable laws. In this regard, the Borrower must note the following illustrations:
    </p>
    <ol type="i">
        <li>If the Due Date for repayment of an Installment is March 31st and the Borrower fails to pay the relevant Installment amount on such date in full before the closure of the day-end process, the loan account of the Borrower shall be classified and reported as overdue with effect from March 31st.</li>
        <li> If the aforesaid Installment amount continues to remain overdue for a period of 30 days from the Due Date, that is, the Borrower fails to pay the relevant Installment amount in full before the closure of the day-end process on the 30th day from the Due Date, the loan account of the Borrower shall be classified and reported as a special mention account-1 ("SMA-1") on April 30th.</li>
        <li> If the aforesaid Installment amount continues to remain overdue for a period of 60 days from the Due Date, that is, the Borrower fails to pay the relevant Installment amount in full before the closure of the day-end process on the 60th day from the Due Date, the loan account of the Borrower shall be classified and reported as a special mention account-2 ("SMA-2") on May 30th.</li>
        <li> If the aforesaid Installment amount continues to remain overdue for a period of 90 days from the Due Date, that is, the Borrower) fails to pay the relevant Installment amount in full before the closure of the day-end process on the 90th day from the Due Date, the loan account of the Borrower shall be classified and reported as a non-performing asset ("NPA") on June 29th.</li>
        <li> A loan account that has been classified as NPAs by the Lender(s) may be upgraded as "standard" asset only if entire arrears of Installment are paid by the Borrower to the Lender(s). Note: Illustrations provided above are only indicative of the classification and reporting practices that will be followed by the Lender(s) and do not dilute the liability of the Borrower to pay the entire Repayment amounts due and payable by the Borrower to the Lender(s).</li>
    </ol>
    <p class="fw">ACKNOWLEDGEMENT: The Co-Lenders acknowledge receipt of your Loan Summary together with the Standard Terms. We will revert within 5 working days subject to furnishing the necessary documents to Co-Lenders' satisfaction.</p>

    <p class="fw">CC details:</p>
</div>

<!--Images-->
<div>

    @if(!empty($addharCardImageFront))
        <img src="{{$addharCardImageFront}}" width="25%"><br>
    @endif

    @if(!empty($addharCardImageBack))
        <img src="{{$addharCardImageBack}}" width="25%"><br>
    @endif

    @if(!empty($panCardImage))
        <img src="{{$panCardImage}}" width="25%"><br>
    @endif

    @if(!empty($passportImage))
        <img src="{{$passportImage}}" width="25%">
    @endif

</div>
</body>

</html>
