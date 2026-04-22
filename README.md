|| Auth |||||||||||||||||||||||||||||||
store-login	// post
	phone

resend-otp-login	// get


verify-otp-login
	otp


store-referral-code		// post
	referral code


store-email		// post
	email


|| Configuration |||||||||||||||||||||||||||||||
get-profile-config	// get
	gender	[0 => Male,1 => Female]
	employeeType [0 => Salaried, 1 => Self Employed]
	LuCompanyName
	LuSalaryMode
	LuEducation
	LuProfession


|| Profile |||||||||||||||||||||||||||||||
update-profile	// post
	first_name
	last_name
	birth_date
	gender	// const

	pincode
	employee_type	// const
	lu_company_name_id
	lu_salary_mode_id
	monthly_income

	pan_number		// {{gridlines_domain}}/pan-api/fetch


verify-pan-number	// post
	pan_number


get-full-profile	// get
	/// get all information about profile


|| KYC |||||||||||||||||||||||||||||||

-- KYC Documents -----
update-kyc-documents	// post
	addhar_number
	addhar_photo
	pan_card_image
	addhar_card_image
	passport_image

verify-addhar-number	// post
	addhar_number

verify-otp-addhar-number	// post
	otp



-- Basic Information -----
update-basic-information		// post
	marital_status		[0 => Single,1 => Married, 2 => Divorced]
	lu_education_id
	lu_profession_id	
	pin_code
	address_line_1
	address_line_2
	city


-- Reference Contacts -----
update-reference-contacts	// post
	father_name
	mother_name
	contact_reference	[0 => father, 1 => mother, 2 => spouse]
	family_phone
	friend_name
	friend_phone



///////////////////
aadhar verify
if true 
    send otp
        after submit otp with reference id
